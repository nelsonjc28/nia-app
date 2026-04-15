<?php

namespace App\Http\Controllers\Student;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\AvailablePhotoCounter;
use App\Models\Category;
use App\Models\Image;
use App\Models\Package;
use App\Models\PackageImage;
use App\Models\Payment;
use App\Models\PurchaseImage;
use App\Models\GroupImage;
use App\Models\PurchasePackage;
use App\Support\BucketFileResponse;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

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


    function createPayment($stripe_payment_id, $amount)
    {
        return Payment::create([
            'stripe_id' => $stripe_payment_id,
            'user_id' => Auth::user()->id,
            'payment_date' => Carbon::now()->format('Y-m-d'),
            'amount' => $amount,
        ]);
    }

    function createPurchaseImage($cartContent, $payment)
    {
        $payment = PurchaseImage::create([
            'group_image_id' => $cartContent->id,
            'payment_id' => $payment->id,
        ]);
    }

    public function downloadImage(Image $image): StreamedResponse
    {
        [$storagePath] = $this->prepareGroupImageDownload($image);

        return BucketFileResponse::streamDownload($storagePath, $image->image);
    }

    /**
     * URL firmada hacia B2/S3 (descarga directa en el navegador), igual que actividades de estudiantes.
     */
    public function downloadImageDirect(Image $image): RedirectResponse|StreamedResponse
    {
        [$storagePath, $resolvedKey] = $this->prepareGroupImageDownload($image);

        $safeName = str_replace(["\r", "\n", '"'], '', $image->image);
        try {
            $url = Storage::temporaryUrl($resolvedKey, now()->addMinutes(30), [
                'ResponseContentDisposition' => 'attachment; filename="'.$safeName.'"',
            ]);

            return redirect()->away($url);
        } catch (\Throwable) {
            return BucketFileResponse::streamDownload($storagePath, $image->image);
        }
    }

    /**
     * @return array{0: string, 1: string} storagePath lógica, clave resuelta en el disco (puede ser public/…)
     */
    private function prepareGroupImageDownload(Image $image): array
    {
        $groupImage = GroupImage::with('group')->find($image->imageable_id);
        if ($groupImage === null || $groupImage->group === null) {
            abort(404);
        }

        if (Auth::user()->role_id == 3 && Auth::user()->can_download == 0) {

            $arrPayment = Payment::where('user_id', Auth::user()->id)->pluck('id');
            $havePurchaseImage = PurchaseImage::where('group_image_id', $groupImage->id)->whereIn('payment_id', $arrPayment)->count();

            if ($havePurchaseImage == 0) {
                $stripe_id = null;

                $payment = $this->createPayment($stripe_id, 0);

                $avPhCounter = AvailablePhotoCounter::where('user_id', Auth::user()->id)->where('is_active', 1)
                    ->where('date_to', '>', Carbon::now())->first();
                $package = Package::where('id', $avPhCounter->package_id)->first();

                $this->createPurchaseImage($groupImage, $payment);
                $avPhCounter->numb_img = $avPhCounter->numb_img + 1;

                if ($avPhCounter->numb_img == $package->to) {
                    $avPhCounter->is_active = 0;
                }

                $avPhCounter->save();
            }
        }

        $storagePath = rtrim((string) config('filesystems.groups_path'), '/').'/'.$groupImage->group->name.'/'.$image->image;
        $resolvedKey = BucketFileResponse::resolvePath($storagePath);
        if ($resolvedKey === null) {
            abort(404);
        }

        return [$storagePath, $resolvedKey];
    }
}
