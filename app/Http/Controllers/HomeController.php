<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\UnionCommittee;
use App\Models\Update;

class HomeController extends Controller
{
    /**
     * The public homepage — mirrors tmcgulberg.com one to one.
     */
    public function index()
    {
        $departments = Category::withCount(['updates' => fn ($q) => $q->published()])
            ->orderByDesc('updates_count')
            ->get();

        $unionCommittees = UnionCommittee::ordered()
            ->withCount(['updates' => fn ($q) => $q->published()])
            ->get();

        $latest = Update::published()
            ->latestFirst()
            ->with('category')
            ->take(6)
            ->get();

        $stats = [
            'updates' => Update::published()->count(),
            'roads' => Category::where('slug', 'roads')->withCount(['updates' => fn ($q) => $q->published()])->first()?->updates_count ?? 0,
            'water' => Category::where('slug', 'water-and-sewerage')->withCount(['updates' => fn ($q) => $q->published()])->first()?->updates_count ?? 0,
            'parks' => Category::where('slug', 'parks')->withCount(['updates' => fn ($q) => $q->published()])->first()?->updates_count ?? 0,
            'schools' => Category::whereIn('slug', ['schools', 'education'])->withCount(['updates' => fn ($q) => $q->published()])->get()->sum('updates_count'),
        ];

        $galleryTiles = Category::whereIn('slug', [
            'roads', 'water-and-sewerage', 'parks', 'schools', 'health',
            'mechanical-and-electrical', 'climate-actions', 'special-initiatives',
        ])->get();

        return view('home', compact(
            'departments',
            'unionCommittees',
            'latest',
            'stats',
            'galleryTiles'
        ));
    }
}
