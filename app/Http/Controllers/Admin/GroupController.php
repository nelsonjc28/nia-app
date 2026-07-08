<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\GroupImage;
use App\Support\GroupContentCache;
use App\Support\GroupImageUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class GroupController extends Controller
{
    private const IMAGES_PER_PAGE = 20;

    public function data(Request $request, $parent_group_id = null)
    {
        $page = max(1, (int) $request->query('page', 1));
        $parentId = ($parent_group_id === 'null' || $parent_group_id === null || $parent_group_id === '')
            ? null
            : (int) $parent_group_id;

        $payload = GroupContentCache::remember($parentId, $page, 60, function () use ($parentId, $page) {
            return $this->buildDataPayload($parentId, $page);
        });

        return response()->json($payload);
    }

    private function buildDataPayload(?int $parentId, int $page): array
    {
        $foldersQuery = Group::query()->select(['id', 'name', 'parent_group_id']);

        if ($parentId !== null) {
            $foldersQuery->where('parent_group_id', $parentId);
        } else {
            $foldersQuery->whereNull('parent_group_id');
        }

        $folders = $foldersQuery->orderBy('name')->get()->map(fn (Group $group) => [
            'id' => $group->id,
            'name' => $group->name,
            'type' => 'folder',
        ])->values();

        $images = [];
        $pagination = null;

        if ($parentId !== null) {
            $imagesPaginator = GroupImage::query()
                ->select(['id', 'group_id', 'price'])
                ->where('group_id', $parentId)
                ->with(['image:id,image,thumbnail,object_key,thumbnail_object_key,imageable_id,imageable_type', 'group:id,name'])
                ->orderByDesc('id')
                ->paginate(self::IMAGES_PER_PAGE, ['*'], 'page', $page);

            $groupName = Group::query()->whereKey($parentId)->value('name') ?? '';

            $images = collect($imagesPaginator->items())->map(function (GroupImage $groupImage) use ($groupName) {
                $image = $groupImage->image;
                $name = $groupImage->group->name ?? $groupName;

                return [
                    'id' => $groupImage->id,
                    'type' => 'image',
                    'thumbnail_url' => $image ? GroupImageUrl::forImage($image, $name, true) : '',
                    'url' => $image ? GroupImageUrl::forImage($image, $name, false) : '',
                ];
            })->values();

            $pagination = [
                'current_page' => $imagesPaginator->currentPage(),
                'last_page' => $imagesPaginator->lastPage(),
                'per_page' => $imagesPaginator->perPage(),
                'total' => $imagesPaginator->total(),
            ];
        }

        return [
            'folders' => $folders,
            'images' => $images,
            'pagination' => $pagination,
        ];
    }

    public function breadcrumb(Group $group)
    {
        $trail = collect([]);
        $current = $group;

        while ($current !== null) {
            $trail->prepend([
                'id' => $current->id,
                'name' => $current->name,
            ]);
            $current = $current->parent;
        }

        return response()->json([
            'current' => [
                'id' => $group->id,
                'name' => $group->name,
            ],
            'trail' => $trail->values(),
        ]);
    }

    public function index()
    {
        return response()->view('admin.group.index');
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string:250',
        ]);

        if ($this->groupFolderExists($request->name)) {
            return response()->json([
                'errors' => [['La carpeta '.$request->name.' ya existe en almacenamiento.']],
            ], 422);
        }

        $group = Group::create([
            'name' => $request->name,
            'parent_group_id' => $request->parent_group_id,
            'password' => $request->password,
        ]);

        try {
            $this->createFolder($group->name);
        } catch (\Throwable $e) {
            Log::error('No se pudo crear la carpeta de grupo en Storage', [
                'group_id' => $group->id,
                'name' => $group->name,
                'disk' => config('filesystems.default'),
                'message' => $e->getMessage(),
            ]);
            $group->delete();

            return response()->json([
                'errors' => [['No se pudo crear la carpeta en el almacenamiento: '.$e->getMessage().' (disco: '.config('filesystems.default').')']],
            ], 422);
        }

        GroupContentCache::bump();

        return response()->json($group);
    }

    /** Archivo marcador para que el prefijo exista de forma visible en S3/B2 (las “carpetas” son solo prefijos). */
    public const GROUP_FOLDER_MARKER = '.nia-group-placeholder';

    /**
     * Crea groups/{nombre} en el disco por defecto (.env FILESYSTEM_DRIVER / config filesystems.default).
     * En S3/B2 además escribe un objeto marcador: makeDirectory puede fallar sin error visible en la consola.
     */
    public function createFolder(string $groupName): void
    {
        $safe = $this->sanitizeGroupFolderName($groupName);
        if ($safe === '') {
            throw new \InvalidArgumentException('Nombre de grupo no válido para la carpeta.');
        }

        $diskName = config('filesystems.default');
        $disk = Storage::disk($diskName);
        $prefix = rtrim((string) config('filesystems.groups_path'), '/').'/'.$safe;
        $marker = $prefix.'/'.self::GROUP_FOLDER_MARKER;

        if (! $disk->makeDirectory($prefix)) {
            Log::warning('Storage::makeDirectory devolvió false', ['path' => $prefix, 'disk' => $diskName]);
        }

        if (! $disk->put($marker, "nia\n")) {
            throw new \RuntimeException('put() falló al crear el marcador de carpeta.');
        }
    }

    /**
     * Comprueba si ya existe groups/{nombre} en Storage o la carpeta legacy en public/groups.
     */
    private function groupFolderExists(string $name): bool
    {
        $safe = $this->sanitizeGroupFolderName($name);
        if ($safe === '') {
            return true;
        }

        $prefix = rtrim((string) config('filesystems.groups_path'), '/').'/'.$safe;
        if (is_dir(public_path('groups/'.$safe))) {
            return true;
        }

        $disk = Storage::disk(config('filesystems.default'));
        if ($disk->exists($prefix.'/'.self::GROUP_FOLDER_MARKER)) {
            return true;
        }
        if ($disk->directoryExists($prefix)) {
            return true;
        }

        $groupsBase = rtrim((string) config('filesystems.groups_path'), '/');
        try {
            foreach ($disk->directories($groupsBase) as $dir) {
                if (basename($dir) === $safe) {
                    return true;
                }
            }
        } catch (\Throwable) {
            // bucket vacío o sin permiso de listado: seguimos con otras comprobaciones
        }

        try {
            if (count($disk->files($prefix)) > 0) {
                return true;
            }
        } catch (\Throwable) {
            // prefijo inexistente
        }

        return false;
    }

    private function sanitizeGroupFolderName(string $name): string
    {
        $trimmed = trim($name);
        $trimmed = str_replace(['..', "\0"], '', $trimmed);

        return trim(str_replace('\\', '/', $trimmed), '/');
    }

    private function deleteGroupStorageFolder(string $groupName): void
    {
        $safe = $this->sanitizeGroupFolderName($groupName);
        if ($safe === '') {
            return;
        }

        $disk = Storage::disk(config('filesystems.default'));
        $canonical = rtrim((string) config('filesystems.groups_path'), '/').'/'.$safe;
        $legacyRoot = 'groups/'.$safe;

        foreach (array_unique([$canonical, $legacyRoot]) as $prefix) {
            try {
                $disk->deleteDirectory($prefix);
            } catch (\Throwable $e) {
                Log::warning('No se pudo borrar la carpeta de grupo en Storage', [
                    'path' => $prefix,
                    'message' => $e->getMessage(),
                ]);
            }
        }
    }

    public function show(Group $group)
    {
        return response()->json($group);
    }

    public function update(Request $request, Group $group)
    {

        $request->validate([
            'name' => 'required|string:250',
        ]);

        $group->update([
            'name' => $request->name,
            'parent_group_id' => $request->parent_group_id,
            'password' => $request->password ? $request->password : $group->password,
        ]);

        GroupContentCache::bump();

        return response()->json($group);
    }

    public function content(Group $group)
    {
        $parents = collect([]);

        $parent = $group->parent;

        while (! is_null($parent)) {
            $parents->push($parent);
            $parent = $parent->parent;
        }
        $parents = $parents->sortBy('id');

        return response()->view('admin.group.content', compact('group', 'parents'));
    }

    public function delete(Group $group)
    {
        $publicPath = public_path();

        $rutaCarpeta = $publicPath.'/groups/'.$group->name;

        if (is_dir($rutaCarpeta)) {
            $archivos = glob($rutaCarpeta.'/*');

            foreach ($archivos as $archivo) {
                if (is_dir($archivo)) {
                    $this->eliminarDirectorio($archivo);
                } else {
                    unlink($archivo);
                }
            }
        }
        if (file_exists($rutaCarpeta)) {
            rmdir($rutaCarpeta);
        }

        $this->deleteGroupStorageFolder($group->name);

        $this->deleteSubgroups($group);

        $group->delete();

        GroupContentCache::bump();

        return response()->json($group);
    }

    public function deleteSubgroups(Group $group)
    {
        Group::where('parent_group_id', $group->id)->get()->each(function (Group $gp) {
            $this->deleteGroupStorageFolder($gp->name);

            $publicPath = public_path();

            $rutaCarpeta = $publicPath.'/groups/'.$gp->name;

            if (is_dir($rutaCarpeta)) {
                $archivos = glob($rutaCarpeta.'/*');

                foreach ($archivos as $archivo) {
                    if (is_dir($archivo)) {
                        $this->eliminarDirectorio($archivo);
                    } else {
                        unlink($archivo);
                    }
                }
            }
            if (file_exists($rutaCarpeta)) {
                rmdir($rutaCarpeta);
            }

            if (Group::where('parent_group_id', $gp->id)->count() != 0) {
                $this->deleteSubgroups($gp);
            }

            $gp->delete();
        });

        return response()->json($group);
    }

    public function eliminarDirectorio($ruta)
    {
        $archivos = glob($ruta.'/*');
        foreach ($archivos as $archivo) {
            if (is_dir($archivo)) {
                $this->eliminarDirectorio($archivo);
            } else {
                unlink($archivo);
            }
        }
        if (file_exists($ruta)) {
            rmdir($ruta);
        }
    }
}
