<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\UnionCommittee;
use App\Models\Update;
use Illuminate\Http\Request;

class Gulberg360Controller extends Controller
{
    /**
     * GULBERG 360 — searchable archive of every update
     * (keyword + UC, block, department, year and month filters).
     */
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:200'],
            'uc' => ['nullable', 'integer', 'min:1', 'max:8'],
            'block' => ['nullable', 'integer', 'min:1', 'max:22'],
            'department' => ['nullable', 'string', 'max:100'],
            'year' => ['nullable', 'integer', 'min:2020', 'max:2100'],
            'month' => ['nullable', 'integer', 'min:1', 'max:12'],
        ]);

        $query = Update::published()->latestFirst()->with(['category', 'unionCommittees']);

        if (! empty($filters['q'])) {
            $term = $filters['q'];
            $query->where(function ($q) use ($term) {
                $q->where('title_ur', 'like', "%{$term}%")
                    ->orWhere('title_en', 'like', "%{$term}%")
                    ->orWhere('excerpt_ur', 'like', "%{$term}%")
                    ->orWhere('excerpt_en', 'like', "%{$term}%");
            });
        }

        if (! empty($filters['uc'])) {
            $query->whereHas('unionCommittees', fn ($q) => $q->where('union_committees.uc_no', $filters['uc']));
        }

        if (! empty($filters['block'])) {
            $query->where('block_no', $filters['block']);
        }

        if (! empty($filters['department'])) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $filters['department']));
        }

        if (! empty($filters['year'])) {
            $query->whereYear('published_at', $filters['year']);
        }

        if (! empty($filters['month'])) {
            $query->whereMonth('published_at', $filters['month']);
        }

        $updates = $query->paginate(12)->withQueryString();

        return view('gulberg360', [
            'updates' => $updates,
            'filters' => $filters,
            'categories' => Category::orderBy('name')->get(),
            'unionCommittees' => UnionCommittee::ordered()->get(),
        ]);
    }
}
