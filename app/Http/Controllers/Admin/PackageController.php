<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\GroupImage;
use App\Models\Image;
use App\Models\Package;
use App\Models\PackageImage;
use Img;
use PHPUnit\TextUI\XmlConfiguration\Groups;

class PackageController extends Controller
{
    public function data($query = null)
    {
        $packages = Package::query()/* where('role_id', self::INSTRUCTOR) */;
        if ($query != 'null') {
            $packages = $packages->where('name', 'LIKE', '%' . $query . '%');
        }

        $packages = $packages->groupBy('id')->paginate(20);
        // return response()->json($categories);

        return response()->json([
            view('admin.package.section.tcontent', compact('packages'))->render(),
            view('admin.package.section.pagination', compact('packages'))->render(),
        ]);
    }

    public function index()
    {
        $packages = Package::all();
        return response()->view('admin.package.index', compact('packages'));
    }

    public function create()
    {
        $groups = Group::all();
        return response()->view('admin.package.create', compact('groups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'from' => 'required',
            'price' => 'required',
            'to' => 'required',
        ]);

        $package = Package::create([
            'from' => $request->from,
            'price' => $request->price,
            'to' => $request->to,
        ]);

        return response()->json($package);
    }

    public function update(Request $request, Package $package)
    {
        $request->validate([
            'from' => 'required',
            'price' => 'required',
            'to' => 'required',
        ]);

        $package->update([
            'from' => $request->from,
            'price' => $request->price,
            'to' => $request->to,
        ]);

        return response()->json($package);
    }

    public function createPackageImage(Package $package, $arrGroupImage)
    {

        foreach ($arrGroupImage as $groupImage) {

            PackageImage::create([
                'package_id' => $package->id,
                'group_image_id' => $groupImage,
            ]);
        }
    }

    public function edit(Package $package)
    {
        $packageImages = PackageImage::where('package_id', $package->id)->pluck('group_image_id')->toArray();
        $groups = Group::all();
        return response()->view('admin.package.edit', compact('package', 'groups', 'packageImages'));
    }

    public function deletePackageImage(Package $package)
    {
        PackageImage::where('package_id', $package->id)->get()->each(function (PackageImage $packageImage) {
            $packageImage->delete();
        });
    }

    public function show(Package $package)
    {
        return response()->json($package);
    }

    public function delete(Package $package)
    {
        $package->delete();
        return response()->json($package);
    }
}
