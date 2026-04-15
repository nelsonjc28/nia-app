<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\GroupImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class GroupController extends Controller
{
    public function data($parent_group_id)
    {
        $groupImages = null;
        $groups = Group::query()/* where('role_id', self::INSTRUCTOR) */;
        if ($parent_group_id != 'null') {
            $groups = $groups->where('parent_group_id', $parent_group_id);
            $groupImages = GroupImage::where('group_id', $parent_group_id)->with(['image', 'group'])->get();
        } else {
            $groups = $groups->whereNull('parent_group_id');
        }

        $groups = $groups->get();
        // return response()->json($categories);

        return response()->json([
            $groups,
            $groupImages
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

        /* if ($request->name != $group->name) {
            if (!file_exists(public_path() . '/groups/' . $group->name)) {
                rename(public_path() . '/groups/' . $group->name, public_path() . '/groups/' . $request->name);
                dd('/Users/macbook/Desktop/carpeta sin título');
            }
        } */

        $group->update([
            'name' => $request->name,
            'parent_group_id' => $request->parent_group_id,
            'password' => $request->password ? $request->password : $group->password,
        ]);

        return response()->json($group);
    }

    public function content(Group $group)
    {
        $parents = collect([]);

        $parent = $group->parent;

        while (!is_null($parent)) {
            $parents->push($parent);
            $parent = $parent->parent;
        }
        $parents = $parents->sortBy('id');
        return response()->view('admin.group.content', compact('group', 'parents'));
    }

    public function delete(Group $group)
    {
        $publicPath = public_path();


        $rutaCarpeta = $publicPath . '/groups/' . $group->name;

        if (is_dir($rutaCarpeta)) {
            $archivos = glob($rutaCarpeta . '/*');

            foreach ($archivos as $archivo) {
                if (is_dir($archivo)) {
                    $this->eliminarDirectorio($archivo);
                } else {
                    unlink($archivo);
                }
            }
        }
        if(file_exists($rutaCarpeta)){
            rmdir($rutaCarpeta);
        }

        $this->deleteGroupStorageFolder($group->name);

        $this->deleteSubgroups($group);

        $group->delete();

        return response()->json($group);
    }

    public function deleteSubgroups(Group $group)
    {
        Group::where('parent_group_id',$group->id)->get()->each(function(Group $gp){
            $this->deleteGroupStorageFolder($gp->name);

            $publicPath = public_path();

            $rutaCarpeta = $publicPath . '/groups/' . $gp->name;
    
            if (is_dir($rutaCarpeta)) {
                $archivos = glob($rutaCarpeta . '/*');
    
                foreach ($archivos as $archivo) {
                    if (is_dir($archivo)) {
                        $this->eliminarDirectorio($archivo);
                    } else {
                        unlink($archivo);
                    }
                }
            }
            if(file_exists($rutaCarpeta)){
                rmdir($rutaCarpeta);
            }

            if(Group::where('parent_group_id',$gp->id)->count() != 0){
                $this->deleteSubgroups($gp);
            }
    
            $gp->delete();
        });

        return response()->json($group);
    }


    
    

    public function eliminarDirectorio($ruta)
    {
        $archivos = glob($ruta . '/*');
        foreach ($archivos as $archivo) {
            if (is_dir($archivo)) {
                $this->eliminarDirectorio($archivo);
            } else {
                unlink($archivo);
            }
        }
        if(file_exists($ruta)){
            rmdir($ruta);
        }
    }
}
