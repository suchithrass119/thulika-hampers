<?php

namespace App\Modules\Catalog\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Enums\CategoryStatus;
use App\Modules\Catalog\Http\Requests\AdminIndexRequest;
use App\Modules\Catalog\Http\Requests\CategoryRequest;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Services\CategoryGuard;
use App\Modules\Catalog\Services\ImageService;
use App\Modules\Content\Services\AuditLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class CategoryController extends Controller
{
    public function index(AdminIndexRequest $request): View
    {
        $this->authorize('viewAny', Category::class);

        $query = Category::query()->with('parent')->withCount('products');
        $search = $request->search();

        if ($search !== '') {
            $like = '%'.addcslashes($search, '%_\\').'%';
            $query->where(function (Builder $inner) use ($like): void {
                $inner->where('name', 'like', $like)->orWhere('slug', 'like', $like);
            });
        }

        if ($request->filter('status') !== '') {
            $query->where('status', $request->filter('status'));
        }

        $parent = $request->filter('parent');
        if ($parent === 'root') {
            $query->whereNull('parent_id');
        } elseif ($parent !== '') {
            $query->whereHas('parent', fn (Builder $parents) => $parents->where('slug', $parent));
        }

        match ($request->sort('order')) {
            'name' => $query->orderBy('name'),
            'newest' => $query->orderByDesc('created_at'),
            'oldest' => $query->orderBy('created_at'),
            'status' => $query->orderBy('status')->orderBy('name'),
            default => $query->orderBy('sort_order')->orderBy('name'),
        };

        return view('admin.categories.index', [
            'categories' => $query->paginate($request->perPage())->withQueryString(),
            'filters' => $request->queryValues(),
            'parents' => Category::query()->orderBy('name')->get(['id', 'name', 'slug']),
            'statuses' => CategoryStatus::cases(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Category::class);

        return view('admin.categories.form', [
            'category' => new Category,
            'parents' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(CategoryRequest $request, CategoryGuard $guard, ImageService $images, AuditLogger $audit): RedirectResponse
    {
        $category = $this->persist(new Category, $request, $guard, $images);
        $audit->record($request->user(), 'category.created', $category, ['name' => $category->name, 'slug' => $category->slug]);

        return redirect()->route('admin.categories.edit', $category)->with('status', 'Category saved.');
    }

    public function show(Category $category): View
    {
        $this->authorize('view', $category);

        return view('admin.categories.show', [
            'category' => $category->load(['parent', 'primaryImage', 'products' => fn ($query) => $query->orderBy('name')->limit(20)]),
        ]);
    }

    public function edit(Category $category): View
    {
        $this->authorize('update', $category);

        return view('admin.categories.form', [
            'category' => $category->load('primaryImage'),
            'parents' => Category::query()->whereKeyNot($category->id)->orderBy('name')->get(),
        ]);
    }

    public function update(CategoryRequest $request, Category $category, CategoryGuard $guard, ImageService $images, AuditLogger $audit): RedirectResponse
    {
        $this->persist($category, $request, $guard, $images);
        $audit->record($request->user(), 'category.updated', $category, ['name' => $category->name, 'slug' => $category->slug]);

        return redirect()->route('admin.categories.edit', $category)->with('status', 'Category saved.');
    }

    public function archive(Request $request, Category $category, CategoryGuard $guard, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('archive', $category);
        $guard->assertCanArchive($category);
        $category->status = CategoryStatus::Archived;
        $category->save();
        $audit->record($request->user(), 'category.archived', $category, ['name' => $category->name, 'slug' => $category->slug]);

        return redirect()->route('admin.categories.index')->with('status', 'Category archived.');
    }

    public function restore(Request $request, Category $category, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('restore', $category);
        abort_unless($category->status === CategoryStatus::Archived, 404);
        $category->status = CategoryStatus::Disabled;
        $category->save();
        $audit->record($request->user(), 'category.restored', $category, ['name' => $category->name, 'slug' => $category->slug]);

        return redirect()->route('admin.categories.edit', $category)->with('status', 'Category restored as inactive.');
    }

    private function persist(Category $category, CategoryRequest $request, CategoryGuard $guard, ImageService $images): Category
    {
        $data = $request->validated();
        $parentId = isset($data['parent_id']) ? (int) $data['parent_id'] : null;
        $guard->assertParentIsSafe($parentId, $category->id);

        if (($data['status'] ?? '') === CategoryStatus::Archived->value) {
            $guard->assertCanArchive($category);
        }

        return DB::transaction(function () use ($category, $data, $parentId, $request, $images): Category {
            $category->parent_id = $parentId;
            $category->name = (string) $data['name'];
            $category->slug = (string) $data['slug'];
            $category->description = (string) ($data['description'] ?? '');
            $category->sort_order = (int) ($data['sort_order'] ?? 0);
            $category->status = CategoryStatus::from((string) $data['status']);
            $category->image_alt = (string) ($data['image_alt'] ?? $category->image_alt);
            $category->save();

            if ($request->hasFile('image')) {
                $images->storeForCategory($category, $request->file('image'), (string) ($data['image_alt'] ?: $category->name));
            }

            return $category;
        });
    }
}
