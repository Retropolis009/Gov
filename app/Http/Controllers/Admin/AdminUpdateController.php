<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\UnionCommittee;
use App\Models\Update;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminUpdateController extends Controller
{
    /**
     * List updates with keyword search and status filter.
     */
    public function index(Request $request)
    {
        $query = Update::with('category')->latest('published_at');

        if ($request->filled('q')) {
            $term = $request->input('q');
            $query->where(function ($q) use ($term) {
                $q->where('title_en', 'like', "%{$term}%")
                    ->orWhere('title_ur', 'like', "%{$term}%")
                    ->orWhere('slug', 'like', "%{$term}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        return view('admin.updates.index', [
            'updates' => $query->paginate(15)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Create form.
     */
    public function create()
    {
        return view('admin.updates.form', [
            'update' => new Update(['status' => 'published', 'photo_count' => 0]),
            'categories' => Category::orderBy('name')->get(),
            'unionCommittees' => UnionCommittee::ordered()->get(),
        ]);
    }

    /**
     * Persist a new update.
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);

        $update = Update::create($data + ['slug' => $this->slug($data['title_en'])]);
        $update->unionCommittees()->sync($request->input('union_committees', []));

        return redirect()->route('admin.updates.index')
            ->with('status', 'Update published.');
    }

    /**
     * Edit form.
     */
    public function edit(Update $update)
    {
        $update->load('unionCommittees');

        return view('admin.updates.form', [
            'update' => $update,
            'categories' => Category::orderBy('name')->get(),
            'unionCommittees' => UnionCommittee::ordered()->get(),
        ]);
    }

    /**
     * Update an existing update.
     */
    public function update(Request $request, Update $update)
    {
        $data = $this->validated($request);

        $slug = $update->slug;
        if ($update->title_en !== $data['title_en']) {
            $slug = $this->slug($data['title_en'], $update->id);
        }

        $update->update($data + ['slug' => $slug]);
        $update->unionCommittees()->sync($request->input('union_committees', []));

        return redirect()->route('admin.updates.index')
            ->with('status', 'Update saved.');
    }

    /**
     * Delete an update.
     */
    public function destroy(Update $update)
    {
        $update->unionCommittees()->detach();
        $update->delete();

        return redirect()->route('admin.updates.index')
            ->with('status', 'Update deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'title_en' => ['required', 'string', 'max:255'],
            'title_ur' => ['required', 'string', 'max:255'],
            'excerpt_en' => ['nullable', 'string', 'max:500'],
            'excerpt_ur' => ['nullable', 'string', 'max:500'],
            'body_en' => ['nullable', 'string'],
            'body_ur' => ['nullable', 'string'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'block_no' => ['nullable', 'integer', 'min:1', 'max:22'],
            'photo_count' => ['nullable', 'integer', 'min:0', 'max:100'],
            'status' => ['required', 'in:published,draft'],
            'published_at' => ['required', 'date'],
        ]);
    }

    private function slug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'update';
        $slug = $base;
        $i = 2;

        while (Update::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
