<?php

namespace App\Http\Controllers;

use App\Models\Update;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UpdateController extends Controller
{
    /**
     * A single published update (post) — Urdu first, then English,
     * followed by the photo grid.
     */
    public function show(string $slug)
    {
        $update = Update::published()
            ->where('slug', $slug)
            ->with(['category', 'unionCommittees'])
            ->firstOrFail();

        $related = Update::published()
            ->where('id', '!=', $update->id)
            ->where('category_id', $update->category_id)
            ->latestFirst()
            ->take(4)
            ->get();

        return view('updates.show', compact('update', 'related'));
    }
}
