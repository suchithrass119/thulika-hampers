<?php

namespace App\Modules\Catalog\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Enums\CategoryStatus;
use App\Modules\Catalog\Http\Requests\CategoryRequest;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Services\CategoryGuard;
use App\Modules\Catalog\Services\ImageService;
use App\Modules\Content\Services\AuditLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class CategoryController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Category::class);

        return view('admin.categories.index', [
            'categories' => Category::query()->with('parent')->orderBy('sort_order')->orderBy('name')->get(),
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
        $audit->record($request->user(), 'category.created', $category, ['slug' => $category->slug]);

        return redirect()->route('admin.categories.edit', $category)->with('status', 'Category saved.');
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
        $audit->record($request->user(), 'category.updated', $category, ['slug' => $category->slug]);

        return redirect()->route('admin.categories.edit', $category)->with('status', 'Category saved.');
    }

    public function archive(Request $request, Category $category, CategoryGuard $guard, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('archive', $category);
        $guard->assertCanArchive($category);
        $category->status = CategoryStatus::Archived;
        $category->save();
        $audit->record($request->user(), 'category.archived', $category, ['slug' => $category->slug]);

        return redirect()->route('admin.categories.index')->with('status', 'Category archived.');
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
