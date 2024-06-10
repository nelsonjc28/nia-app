<?php

namespace App\Http\Controllers\Student;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Image;
use App\Models\Package;
use App\Models\PackageImage;
use App\Models\Payment;
use App\Models\PurchaseImage;
use App\Models\GroupImage;
use App\Models\PurchasePackage;
use Illuminate\Support\Facades\Auth;

class MyImageController extends Controller
{
    public function index($parent_group_id = null)
    {
        $myImages = Payment::where('user_id', Auth::user()->id)
            ->get()->map(function (Payment $payment) {

                return $payment->purchaseImages->map(function (PurchaseImage $purchaseImage) {
                    $groupImage = $purchaseImage->groupImage;
                    return Image::where('imageable_type', get_class($groupImage))
                        ->where('imageable_id', $groupImage->id)->where('type', 'original')->first();
                });
            });

        $myPackages = []; /* Payment::where('user_id', Auth::user()->id)
            ->get()->map(function (Payment $payment) {
                if ($payment->purchasePackages->count() > 0) {
                    return $payment->purchasePackages->map(function (PurchasePackage $purchasePackage) {
                        return $purchasePackage->package;
                    });
                }
            })->filter(); */

        $categories = Category::select(['id', 'icon', 'name'])->get();
        $groupImages = null;
        /* $groups = Group::query()/* where('role_id', self::INSTRUCTOR) *;
        if ($parent_group_id != 'null') {
            $groups = $groups->where('parent_group_id', $parent_group_id);
            $groupImages = GroupImage::where('group_id', $parent_group_id)->with('image')->get();
        } else {
            $groups = $groups->whereNull('parent_group_id');
        }
        $groups = $groups->get();
 */
        return response()->view('student.myImage.content', compact('myImages', 'myPackages', 'categories'));
    }

    public function packageContent(Package $package)
    {
        $myPackages = [];

        $myImages = $package->packageImages->map(function (PackageImage $packageImage) {
            $groupImage = $packageImage->groupImage;
            return Image::where('imageable_type', get_class($groupImage))
                ->where('imageable_id', $groupImage->id)->where('type', 'original')->first();
            /*  }); */
        })->filter();

        $categories = Category::select(['id', 'icon', 'name'])->get();
        $groupImages = null;
        /* $groups = Group::query()/* where('role_id', self::INSTRUCTOR) *;
        if ($parent_group_id != 'null') {
            $groups = $groups->where('parent_group_id', $parent_group_id);
            $groupImages = GroupImage::where('group_id', $parent_group_id)->with('image')->get();
        } else {
            $groups = $groups->whereNull('parent_group_id');
        }
        $groups = $groups->get();
 */
        return response()->view('student.myImage.contentPackage', compact('myImages', 'package', 'categories'));
    }

    public function downloadImage(Image $image)
    {
        $groupImage = GroupImage::find($image->imageable_id);
        dd($groupImage->group);
        $file_path = public_path('groups/'.$groupImage->group->name.'/' . $image->image);
        return response()->download($file_path);
    }
}
