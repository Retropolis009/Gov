<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\UnionCommittee;
use App\Models\Update;
use Illuminate\Http\Request;

class AdvanceSearchController extends Controller
{
    /**
     * Advance search — keyword, UC, block, department and a date range.
     * Results appear on the same page once the form is submitted.
     */
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $unionCommittees = UnionCommittee::ordered()->get();

        $filters = [
            'q' => (string) $request->input('q', ''),
            'uc' => $request->input('uc'),
            'block' => $request->input('block'),
            'department' => $request->input('department'),
            'from' => $request->input('from'),
            'to' => $request->input('to'),
        ];

        $results = null;

        if ($request->hasAny(['q', 'uc', 'block', 'department', 'from', 'to'])) {
            $query = Update::published()->latestFirst()->with(['category', 'unionCommittees']);

            if ($filters['q'] !== '') {
                $term = $filters['q'];
                $query->where(function ($q) use ($term) {
                    $q->where('title_ur', 'like', "%{$term}%")
                        ->orWhere('title_en', 'like', "%{$term}%")
                        ->orWhere('excerpt_en', 'like', "%{$term}%");
                });
            }

            if ($filters['uc']) {
                $query->whereHas('unionCommittees', fn ($q) => $q->where('union_committees.uc_no', (int) $filters['uc']));
            }

            if ($filters['block']) {
                $query->where('block_no', (int) $filters['block']);
            }

            if ($filters['department']) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $filters['department']));
            }

            if ($filters['from']) {
                $query->whereDate('published_at', '>=', $filters['from']);
            }

            if ($filters['to']) {
                $query->whereDate('published_at', '<=', $filters['to']);
            }

            $results = $query->paginate(12)->withQueryString();
        }

        return view('advance-search', compact('categories', 'unionCommittees', 'filters', 'results'));
    }
}
