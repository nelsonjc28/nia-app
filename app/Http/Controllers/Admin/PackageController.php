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
            'name' => 'required|string:250',
            'price' => 'required',
            'groupImage' => 'required',
        ]);

        $package = Package::create([
            'name' => $request->name,
            'price' => $request->price,
        ]);

        $this->createPackageImage($package, $request->groupImage);
        return redirect()->route('package')->with('success', 'Paquete creado con exito!');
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

    public function update(Request $request, Package $package)
    {
        $request->validate([
            'name' => 'required|string:250',
            'price' => 'required',
            'groupImage' => 'required',
        ]);

        $package->update([
            'name' => $request->name,
            'price' => $request->price,
        ]);

        $this->deletePackageImage($package);
        $this->createPackageImage($package, $request->groupImage);
        return redirect()->route('package')->with('success', 'Paquete actualizado con exito!');
    }

    public function deletePackageImage(Package $package)
    {
        PackageImage::where('package_id', $package->id)->get()->each(function (PackageImage $packageImage) {
            $packageImage->delete();
        });
    }

    public function delete(Package $package)
    {
        $package->delete();
        return redirect()->route('package')->with('success', 'Paquete actualizado con exito!');
    }
}
