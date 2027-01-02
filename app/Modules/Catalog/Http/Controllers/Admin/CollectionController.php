<?php

namespace App\Modules\Catalog\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Enums\CollectionType;
use App\Modules\Catalog\Enums\RecordStatus;
use App\Modules\Catalog\Http\Requests\AdminIndexRequest;
use App\Modules\Catalog\Http\Requests\CollectionRequest;
use App\Modules\Catalog\Models\Collection;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Services\ImageService;
use App\Modules\Content\Services\AuditLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class CollectionController extends Controller
{
    public function index(AdminIndexRequest $request): View
    {
        $this->authorize('viewAny', Collection::class);

        $query = Collection::query()->withCount('products');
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

        if ($request->filter('type') !== '') {
            $query->where('type', $request->filter('type'));
        }

        match ($request->sort('order')) {
            'name' => $query->orderBy('name'),
            'newest' => $query->orderByDesc('created_at'),
            'oldest' => $query->orderBy('created_at'),
            'status' => $query->orderBy('status')->orderBy('name'),
            default => $query->orderBy('sort_order')->orderBy('name'),
        };

        return view('admin.collections.index', [
            'collections' => $query->paginate($request->perPage())->withQueryString(),
            'filters' => $request->queryValues(),
            'statuses' => RecordStatus::cases(),
            'types' => CollectionType::cases(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Collection::class);

        return view('admin.collections.form', $this->formData(new Collection));
    }

    public function store(CollectionRequest $request, ImageService $images, AuditLogger $audit): RedirectResponse
    {
        $collection = $this->persist(new Collection, $request, $images);
        $audit->record($request->user(), 'collection.created', $collection, ['name' => $collection->name, 'slug' => $collection->slug]);

        return redirect()->route('admin.collections.edit', $collection)->with('status', 'Collection saved.');
    }

    public function show(Collection $collection): View
    {
        $this->authorize('view', $collection);

        return view('admin.collections.show', [
            'collection' => $collection->load(['primaryImage', 'products' => fn ($query) => $query->orderBy('name')->limit(40)]),
        ]);
    }

    public function edit(Collection $collection): View
    {
        $this->authorize('update', $collection);
        $collection->load(['primaryImage', 'products']);

        return view('admin.collections.form', $this->formData($collection));
    }

    public function update(CollectionRequest $request, Collection $collection, ImageService $images, AuditLogger $audit): RedirectResponse
    {
        $this->persist($collection, $request, $images);
        $audit->record($request->user(), 'collection.updated', $collection, ['name' => $collection->name, 'slug' => $collection->slug]);

        return redirect()->route('admin.collections.edit', $collection)->with('status', 'Collection saved.');
    }

    public function archive(Request $request, Collection $collection, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('archive', $collection);
        $collection->status = RecordStatus::Archived;
        $collection->is_active = false;
        $collection->save();
        $audit->record($request->user(), 'collection.archived', $collection, ['name' => $collection->name, 'slug' => $collection->slug]);

        return redirect()->route('admin.collections.index')->with('status', 'Collection archived.');
    }

    public function restore(Request $request, Collection $collection, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('archive', $collection);
        abort_unless($collection->status === RecordStatus::Archived, 404);
        $collection->status = RecordStatus::Disabled;
        $collection->is_active = false;
        $collection->save();
        $audit->record($request->user(), 'collection.restored', $collection, ['name' => $collection->name, 'slug' => $collection->slug]);

        return redirect()->route('admin.collections.edit', $collection)->with('status', 'Collection restored as inactive.');
    }

    private function persist(Collection $collection, CollectionRequest $request, ImageService $images): Collection
    {
        $data = $request->validated();

        return DB::transaction(function () use ($collection, $data, $request, $images): Collection {
            $status = RecordStatus::from((string) $data['status']);
            $collection->name = (string) $data['name'];
            $collection->slug = (string) $data['slug'];
            $collection->tagline = (string) ($data['tagline'] ?? '');
            $collection->type = CollectionType::from((string) $data['type']);
            $collection->sort_order = (int) ($data['sort_order'] ?? 0);
            $collection->status = $status;
            $collection->is_active = $status === RecordStatus::Active;
            $collection->is_demo = (bool) ($data['is_demo'] ?? $collection->is_demo ?? false);
            $collection->image_alt = (string) ($data['image_alt'] ?? $collection->image_alt);
            $collection->save();

            $ids = array_map('intval', $data['products'] ?? []);
            $sync = [];
            foreach ($ids as $order => $id) {
                $sync[$id] = ['sort_order' => $order];
            }
            $collection->products()->sync($sync);

            if ($request->hasFile('image')) {
                $images->storeForCollection($collection, $request->file('image'), (string) ($data['image_alt'] ?: $collection->name));
            }

            return $collection;
        });
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(Collection $collection): array
    {
        return [
            'collection' => $collection,
            'products' => Product::query()->orderBy('name')->get(['id', 'name', 'status']),
            'selected' => $collection->exists ? $collection->products->pluck('id')->all() : [],
            'types' => CollectionType::cases(),
        ];
    }
}
