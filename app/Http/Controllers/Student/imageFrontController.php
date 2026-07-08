<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AvailablePhotoCounter;
use App\Models\Category;
use App\Models\Group;
use App\Models\GroupImage;
use App\Models\Package;
use App\Models\Payment;
use App\Models\PurchaseImage;
use App\Support\GroupContentCache;
use App\Support\GroupImageUrl;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class imageFrontController extends Controller
{
    private const IMAGES_PER_PAGE = 20;

    public function index($parent_group_id = null)
    {
        return response()->view('student.photo.content', $this->baseViewData($parent_group_id));
    }

    public function data(Request $request, $parent_group_id = null)
    {
        $page = max(1, (int) $request->query('page', 1));
        $parentId = $this->normalizeParentId($parent_group_id);

        if ($parentId !== null && ! $this->isGroupAccessible($parentId)) {
            return response()->json([
                'locked' => true,
                'message' => 'Este grupo es privado. Ingresa la clave para ver su contenido.',
            ], 403);
        }

        $payload = GroupContentCache::remember($parentId, $page, 60, function () use ($parentId, $page) {
            return $this->buildGalleryPayload($parentId, $page);
        });

        $payload['images'] = $this->applyUserContext(Auth::user(), $payload['images']);

        return response()->json($payload);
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

    public function indexPackage(Package $package)
    {
        $password = null;

        $groupImages = $package->packageImages()
            ->with(['groupImage.image', 'groupImage.group'])
            ->get()
            ->map(fn ($packageImage) => $packageImage->groupImage)
            ->filter();

        return response()->view('student.photo.contentPackage', array_merge(
            compact('password', 'groupImages', 'package'),
            ['categories' => $this->navigationCategories()]
        ));
    }

    public function unlock(Request $request, Group $group)
    {
        if ($request->password == $group->password) {
            session()->put($this->unlockSessionKey($group->id), true);

            return redirect()->route('image_front.unlocked', $group->id);
        }

        return redirect()->back()->withErrors(['error' => 'Clave incorrecta']);
    }

    public function unlocked(Request $request, Group $group)
    {
        session()->put($this->unlockSessionKey($group->id), true);

        return response()->view('student.photo.content', array_merge(
            $this->baseViewData($group->id),
            ['password' => 1]
        ));
    }

    private function baseViewData($parent_group_id = null): array
    {
        $parentId = $this->normalizeParentId($parent_group_id);
        $password = null;
        $parents = collect([]);
        $thisGroup = null;

        if ($parentId !== null) {
            $thisGroup = Group::find($parentId);
            if ($thisGroup !== null) {
                $parent = $thisGroup->parent;
                while ($parent !== null) {
                    $parents->push($parent);
                    $parent = $parent->parent;
                }
            }
        }

        $parents = $parents->sortBy('id');
        $packages = Package::orderBy('from', 'ASC')->get(['id', 'from', 'to', 'price']);

        return [
            'password' => $password,
            'thisGroup' => $thisGroup,
            'parents' => $parents,
            'packages' => $packages,
            'categories' => $this->navigationCategories(),
            'currentGroupId' => $parentId,
            'galleryUnlocked' => $parentId === null || $this->isGroupAccessible($parentId),
        ];
    }

    private function navigationCategories()
    {
        return Category::select(['id', 'icon', 'name'])->with('subcategories')->get();
    }

    private function buildGalleryPayload(?int $parentId, int $page): array
    {
        $foldersQuery = Group::query()->select(['id', 'name', 'parent_group_id', 'password']);

        if ($parentId !== null) {
            $foldersQuery->where('parent_group_id', $parentId);
        } else {
            $foldersQuery->whereNull('parent_group_id');
        }

        $folders = $foldersQuery->orderBy('name')->get()->map(fn (Group $group) => [
            'id' => $group->id,
            'name' => $group->name,
            'type' => 'folder',
            'has_password' => ! empty($group->password),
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

                if ($image === null) {
                    return null;
                }

                return [
                    'id' => $groupImage->id,
                    'image_id' => $image->id,
                    'type' => 'image',
                    'thumbnail_url' => GroupImageUrl::forImage($image, $name, true),
                    'full_url' => GroupImageUrl::forImage($image, $name, false),
                ];
            })->filter()->values()->all();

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

    private function applyUserContext($user, array $images): array
    {
        if ($user === null || $images === []) {
            return $images;
        }

        $paymentIds = Payment::query()
            ->where('user_id', $user->id)
            ->pluck('id');

        $purchasedIds = PurchaseImage::query()
            ->whereIn('payment_id', $paymentIds)
            ->pluck('group_image_id')
            ->flip();

        $hasAvailableCounter = AvailablePhotoCounter::query()
            ->where('user_id', $user->id)
            ->where('is_active', 1)
            ->where('package_id', 1)
            ->where('date_to', '>', Carbon::now())
            ->exists();

        $canDownload = (int) ($user->can_download ?? 0) === 1 || $hasAvailableCounter;

        return array_map(function (array $image) use ($purchasedIds, $canDownload) {
            $image['is_sold'] = $purchasedIds->has($image['id']);
            $image['can_download'] = $canDownload;

            return $image;
        }, $images);
    }

    private function normalizeParentId($parent_group_id): ?int
    {
        if ($parent_group_id === null || $parent_group_id === '' || $parent_group_id === 'null') {
            return null;
        }

        return (int) $parent_group_id;
    }

    private function unlockSessionKey(int $groupId): string
    {
        return 'image_front_unlocked_groups.'.$groupId;
    }

    private function isGroupAccessible(?int $groupId): bool
    {
        if ($groupId === null) {
            return true;
        }

        $group = Group::query()->select(['id', 'password'])->find($groupId);
        if ($group === null || empty($group->password)) {
            return true;
        }

        return (bool) session($this->unlockSessionKey($groupId), false);
    }
}
