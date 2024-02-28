<?php

namespace App\Http\Controllers\Student;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Group;
use App\Models\GroupImage;
use App\Models\Package;
use App\Models\PackageImage;

class imageFrontController extends Controller
{
    public function index($parent_group_id = null)
    {
        $password = null;
        $parents = collect([]);

        $thisGroup = null;
        if ($parent_group_id != null) {
            $thisGroup = Group::find($parent_group_id);
            $parent = $thisGroup->parent;

            while (!is_null($parent)) {
                $parents->push($parent);
                $parent = $parent->parent;
            }
        }

        $parents = $parents->sortBy('id');

        $categories = Category::select(['id', 'icon', 'name'])->get();
        $packages = Package::orderBy('from', 'ASC')->get();
        $groupImages = [];
        $groups = Group::query()/* where('role_id', self::INSTRUCTOR) */;
        if ($parent_group_id != null) {
            $groups = $groups->where('parent_group_id', $parent_group_id);
            $groupImages = GroupImage::where('group_id', $parent_group_id)->with('image')->get();
        } else {
            $groups = $groups->whereNull('parent_group_id');
        }
        $groups = $groups->get();

        return response()->view('student.photo.content', compact('password', 'thisGroup', 'groups', 'groupImages', 'categories', 'parents', 'packages'));
    }

    public function indexPackage(Package $package)
    {
        $password = null;


        $categories = Category::select(['id', 'icon', 'name'])->get();
        $groupImages = [];
        $packages = [];
        $groupImages = $package->packageImages->map(function (PackageImage $packageImage) {
            return $packageImage->groupImage;
        });

        return response()->view('student.photo.contentPackage', compact('password', 'groupImages', 'categories', 'package'));
    }

    public function unlock(Request $request, Group $group)
    {
        $groupImages = [];
        $packages = [];
        $password = null;
        if ($request->password == $group->password) {
            $password = 1;
        } else {
            return redirect()->back()->withErrors(['error' => 'Clave incorrecta']);
        }

        return redirect()->route('image_front.unlocked', $group->id);
    }

    public function unlocked(Request $request, Group $group)
    {
        $groupImages = [];
        $packages = Package::orderBy('from', 'ASC')->get();
        $password = 1;
        $parents = collect([]);

        $parent_group_id = $group->id;

        $thisGroup = $group;
        if ($parent_group_id != null) {
            $thisGroup = Group::find($parent_group_id);
            $parent = $thisGroup->parent;

            while (!is_null($parent)) {
                $parents->push($parent);
                $parent = $parent->parent;
            }
        }

        $parents = $parents->sortBy('id');

        $categories = Category::select(['id', 'icon', 'name'])->get();
        $groupImages = null;
        $groups = Group::query()/* where('role_id', self::INSTRUCTOR) */;
        if ($parent_group_id != 'null') {
            $groups = $groups->where('parent_group_id', $parent_group_id);
            $groupImages = GroupImage::where('group_id', $parent_group_id)->with('image')->get();
        } else {
            $groups = $groups->whereNull('parent_group_id');
        }
        $groups = $groups->get();

        return response()->view('student.photo.content', compact('password', 'thisGroup', 'groups', 'groupImages', 'categories', 'parents', 'packages'));
    }
}
