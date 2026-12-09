<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\UnionCommittee;
use App\Models\Update;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Department archive — e.g. /category/roads/
     */
    public function show(Request $request, string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $query = $category->publishedUpdates()->latestFirst()->with(['category', 'unionCommittees']);

        if ($request->filled('block')) {
            $query->where('block_no', (int) $request->input('block'));
        }

        if ($request->filled('uc')) {
            $query->whereHas('unionCommittees', fn ($q) => $q->where('union_committees.uc_no', (int) $request->input('uc')));
        }

        $updates = $query->paginate(12)->withQueryString();

        return view('categories.show', [
            'category' => $category,
            'updates' => $updates,
            'unionCommittees' => UnionCommittee::ordered()->get(),
        ]);
    }
}
