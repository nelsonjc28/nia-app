<?php

namespace App\Jobs;

use App\Models\Group;
use App\Models\GroupImage;
use App\Models\GroupImageUploadBatch;
use App\Models\Image;
use App\Support\GroupContentCache;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Img;
use Throwable;

class ProcessGroupImageToArgos implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 1;

    /** Tiempo máximo del job (subida grande a Argos + respuesta). Ajustar si hace falta. */
    public int $timeout = 1200;

    public function __construct(
        public string $absoluteTempPath,
        public int $groupId,
        public string $batchUuid,
        public string $relativeTempPath,
    ) {}

    public function handle(): void
    {
        $success = false;

        try {
            if (! is_file($this->absoluteTempPath)) {
                Log::warning('ProcessGroupImageToArgos: archivo temporal inexistente', [
                    'path' => $this->absoluteTempPath,
                    'batch' => $this->batchUuid,
                ]);

                return;
            }

            $group = Group::find($this->groupId);
            if ($group === null) {
                Log::error('ProcessGroupImageToArgos: grupo no encontrado', ['group_id' => $this->groupId]);

                return;
            }

            $baseUrl = config('argosma.base_url');
            $uploadUrl = $baseUrl.config('argosma.upload_path');
            $apiKey = config('argosma.api_key');
            $bucket = config('argosma.bucket');

            if ($apiKey === '' || $apiKey === null || $bucket === '' || $bucket === null) {
                throw new \RuntimeException('ARGOSMA_API_KEY o bucket (ARGOSMA_BUCKET / AWS_BUCKET) no configurados.');
            }

            // Misma convención que ImageController::createImage (groups_path + nombre del grupo).
            $carpeta = $this->argosCarpetaForGroup($group);

            $response = Http::timeout((int) config('argosma.timeout', 900))
                ->attach('file', file_get_contents($this->absoluteTempPath), basename($this->absoluteTempPath))
                ->post($uploadUrl, [
                    'api_key' => $apiKey,
                    'perfil' => config('argosma.perfil', 'nia'),
                    'proveedor' => config('argosma.proveedor', 'backblaze'),
                    'bucket' => $bucket,
                    'carpeta' => $carpeta,
                ]);

            if (! $response->successful()) {
                Log::error('ProcessGroupImageToArgos: ArgosMA respondió error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'batch' => $this->batchUuid,
                ]);
                throw new \RuntimeException('ArgosMA HTTP '.$response->status());
            }

            $payload = $response->json();
            if (! is_array($payload)) {
                $payload = [];
            }

            if (($payload['status'] ?? '') !== 'success') {
                throw new \RuntimeException('ArgosMA respondió sin éxito: '.json_encode($payload['status'] ?? null));
            }

            [$imageBasename, $objectKeyStored] = $this->parseArgosPayload($payload);

            if ($imageBasename === '') {
                throw new \RuntimeException('ArgosMA no devolvió file_name utilizable.');
            }

            [$thumbBasename, $thumbObjectKey] = $this->createAndUploadThumbnail(
                $group,
                $imageBasename,
                $objectKeyStored
            );

            $groupImg = GroupImage::create([
                'group_id' => $this->groupId,
                'price' => 0,
            ]);

            Image::create([
                'type' => 'original',
                'image' => $imageBasename,
                'thumbnail' => $thumbBasename,
                'object_key' => $objectKeyStored !== '' ? $objectKeyStored : null,
                'thumbnail_object_key' => $thumbObjectKey !== '' ? $thumbObjectKey : null,
                'upload_batch_uuid' => $this->batchUuid,
                'imageable_id' => $groupImg->id,
                'imageable_type' => GroupImage::class,
            ]);

            GroupContentCache::bump();
            $success = true;
        } catch (Throwable $e) {
            Log::error('ProcessGroupImageToArgos: fallo', [
                'message' => $e->getMessage(),
                'batch' => $this->batchUuid,
                'group_id' => $this->groupId,
            ]);
            $success = false;
        } finally {
            $this->deleteLocalTemp();
            GroupImageUploadBatch::recordJobFinished($this->batchUuid, $success);
        }
    }

    /**
     * ArgosMA devuelve file_name (nombre en bucket), object_key (ruta interna) y opcionalmente url.
     *
     * @return array{0: string, 1: string} [imageBasename para images.image, object_key completo]
     */
    private function parseArgosPayload(array $payload): array
    {
        $data = $payload['data'] ?? [];
        if (! is_array($data)) {
            $data = [];
        }

        $fileName = $payload['file_name'] ?? $data['file_name'] ?? null;
        $fileName = is_string($fileName) ? trim($fileName) : '';

        $objectKeyRaw = $payload['object_key'] ?? $data['object_key'] ?? null;
        $objectKeyRaw = is_string($objectKeyRaw) ? trim(str_replace('\\', '/', $objectKeyRaw)) : '';

        if ($fileName === '') {
            return ['', $objectKeyRaw];
        }

        $imageBasename = basename(str_replace('\\', '/', $fileName));

        return [$imageBasename, $objectKeyRaw];
    }

    /**
     * Prefijo de carpeta en el bucket, idéntico a ImageController (groups_path + nombre del grupo).
     */
    private function argosCarpetaForGroup(Group $group): string
    {
        $groupsPath = rtrim((string) config('filesystems.groups_path'), '/');
        $folder = str_replace('\\', '/', (string) $group->name);

        return $groupsPath.'/'.$folder;
    }

    /**
     * @return array{0: string, 1: string} [thumbnail basename, thumbnail object key]
     */
    private function createAndUploadThumbnail(Group $group, string $originalBasename, string $objectKeyStored): array
    {
        if (! is_file($this->absoluteTempPath)) {
            return ['', ''];
        }

        $thumbBasename = 'thumb_'.$originalBasename;
        $storagePath = $this->argosCarpetaForGroup($group);
        $thumbTempPath = storage_path('app/temp/'.$thumbBasename);

        try {
            if (! is_dir(dirname($thumbTempPath))) {
                mkdir(dirname($thumbTempPath), 0755, true);
            }

            $thumb = Img::make($this->absoluteTempPath);
            $thumb->resize(400, 400, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
            $thumb->save($thumbTempPath, 80);
            Storage::putFileAs($storagePath, new \Illuminate\Http\File($thumbTempPath), $thumbBasename);

            $thumbObjectKey = $objectKeyStored !== ''
                ? preg_replace('#/[^/]+$#', '/'.$thumbBasename, str_replace('\\', '/', $objectKeyStored))
                : $storagePath.'/'.$thumbBasename;

            return [$thumbBasename, (string) $thumbObjectKey];
        } catch (Throwable $e) {
            Log::warning('ProcessGroupImageToArgos: no se pudo generar thumbnail', [
                'message' => $e->getMessage(),
                'batch' => $this->batchUuid,
            ]);

            return ['', ''];
        } finally {
            if (is_file($thumbTempPath)) {
                @unlink($thumbTempPath);
            }
        }
    }

    private function deleteLocalTemp(): void
    {
        try {
            if ($this->relativeTempPath !== '' && Storage::disk('local')->exists($this->relativeTempPath)) {
                Storage::disk('local')->delete($this->relativeTempPath);
            }
        } catch (Throwable $e) {
            Log::warning('ProcessGroupImageToArgos: no se pudo borrar temporal', [
                'relative' => $this->relativeTempPath,
                'message' => $e->getMessage(),
            ]);
        }

        if ($this->absoluteTempPath !== '' && is_file($this->absoluteTempPath)) {
            @unlink($this->absoluteTempPath);
        }
    }
}
