<?php

namespace App\Modules\Catalog\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Enums\RecordStatus;
use App\Modules\Catalog\Http\Requests\AdminIndexRequest;
use App\Modules\Catalog\Http\Requests\OccasionRequest;
use App\Modules\Catalog\Models\Occasion;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Services\ImageService;
use App\Modules\Content\Services\AuditLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class OccasionController extends Controller
{
    public function index(AdminIndexRequest $request): View
    {
        $this->authorize('viewAny', Occasion::class);

        $query = Occasion::query()->withCount('products');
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

        match ($request->sort('order')) {
            'name' => $query->orderBy('name'),
            'newest' => $query->orderByDesc('created_at'),
            'oldest' => $query->orderBy('created_at'),
            'status' => $query->orderBy('status')->orderBy('name'),
            default => $query->orderBy('sort_order')->orderBy('name'),
        };

        return view('admin.occasions.index', [
            'occasions' => $query->paginate($request->perPage())->withQueryString(),
            'filters' => $request->queryValues(),
            'statuses' => RecordStatus::cases(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Occasion::class);

        return view('admin.occasions.form', $this->formData(new Occasion));
    }

    public function store(OccasionRequest $request, ImageService $images, AuditLogger $audit): RedirectResponse
    {
        $occasion = $this->persist(new Occasion, $request, $images);
        $audit->record($request->user(), 'occasion.created', $occasion, ['name' => $occasion->name, 'slug' => $occasion->slug]);

        return redirect()->route('admin.occasions.edit', $occasion)->with('status', 'Occasion saved.');
    }

    public function show(Occasion $occasion): View
    {
        $this->authorize('view', $occasion);

        return view('admin.occasions.show', [
            'occasion' => $occasion->load(['primaryImage', 'products' => fn ($query) => $query->orderBy('name')->limit(40)]),
        ]);
    }

    public function edit(Occasion $occasion): View
    {
        $this->authorize('update', $occasion);
        $occasion->load(['primaryImage', 'products']);

        return view('admin.occasions.form', $this->formData($occasion));
    }

    public function update(OccasionRequest $request, Occasion $occasion, ImageService $images, AuditLogger $audit): RedirectResponse
    {
        $this->persist($occasion, $request, $images);
        $audit->record($request->user(), 'occasion.updated', $occasion, ['name' => $occasion->name, 'slug' => $occasion->slug]);

        return redirect()->route('admin.occasions.edit', $occasion)->with('status', 'Occasion saved.');
    }

    public function archive(Request $request, Occasion $occasion, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('archive', $occasion);
        $occasion->status = RecordStatus::Archived;
        $occasion->is_active = false;
        $occasion->save();
        $audit->record($request->user(), 'occasion.archived', $occasion, ['name' => $occasion->name, 'slug' => $occasion->slug]);

        return redirect()->route('admin.occasions.index')->with('status', 'Occasion archived.');
    }

    public function restore(Request $request, Occasion $occasion, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('archive', $occasion);
        abort_unless($occasion->status === RecordStatus::Archived, 404);
        $occasion->status = RecordStatus::Disabled;
        $occasion->is_active = false;
        $occasion->save();
        $audit->record($request->user(), 'occasion.restored', $occasion, ['name' => $occasion->name, 'slug' => $occasion->slug]);

        return redirect()->route('admin.occasions.edit', $occasion)->with('status', 'Occasion restored as inactive.');
    }

    private function persist(Occasion $occasion, OccasionRequest $request, ImageService $images): Occasion
    {
        $data = $request->validated();

        return DB::transaction(function () use ($occasion, $data, $request, $images): Occasion {
            $status = RecordStatus::from((string) $data['status']);
            $occasion->name = (string) $data['name'];
            $occasion->slug = (string) $data['slug'];
            $occasion->tagline = (string) ($data['tagline'] ?? '');
            $occasion->sort_order = (int) ($data['sort_order'] ?? 0);
            $occasion->status = $status;
            $occasion->is_active = $status === RecordStatus::Active;
            $occasion->image_alt = (string) ($data['image_alt'] ?? $occasion->image_alt);
            $occasion->save();

            $ids = array_map('intval', $data['products'] ?? []);
            $occasion->products()->sync($ids);

            if ($request->hasFile('image')) {
                $images->storeForOccasion($occasion, $request->file('image'), (string) ($data['image_alt'] ?: $occasion->name));
            }

            return $occasion;
        });
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(Occasion $occasion): array
    {
        return [
            'occasion' => $occasion,
            'products' => Product::query()->orderBy('name')->get(['id', 'name', 'status']),
            'selected' => $occasion->exists ? $occasion->products->pluck('id')->all() : [],
        ];
    }
}
