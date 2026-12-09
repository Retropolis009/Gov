<?php

namespace App\Http\Controllers;

use App\Models\Update;

class GalleryController extends Controller
{
    /**
     * Photo gallery — a grid of updates with their photo counts,
     * opening into a lightbox (media itself is left blank in this build).
     */
    public function index()
    {
        $updates = Update::published()
            ->where('photo_count', '>', 0)
            ->latestFirst()
            ->with('category')
            ->paginate(24)
            ->withQueryString();

        return view('gallery', compact('updates'));
    }
}
