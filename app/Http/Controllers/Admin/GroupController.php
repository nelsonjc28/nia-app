<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\GroupImage;
use Illuminate\Http\Request;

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
        if (!file_exists(public_path() . '/groups/' . $request->name)) {

            $group = Group::create([
                'name' => $request->name,
                'parent_group_id' => $request->parent_group_id,
                'password' => $request->password,
            ]);
            $this->createFolder($group->name);
        } else {
            return response()->json([
                'errors' => [["La carpeta ".$request->name." ya existe."]]
            ], 422);
        }


        return response()->json($group);
    }

    public function createFolder($groupName)
    {
        $publicPath = public_path();
        $nuevaCarpeta = $publicPath . '/groups/' . $groupName;
        mkdir($nuevaCarpeta, 0777, true);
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

        $this->deleteSubgroups($group);

        $group->delete();

        return response()->json($group);
    }

    public function deleteSubgroups(Group $group)
    {
        Group::where('parent_group_id',$group->id)->get()->each(function(Group $gp){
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
