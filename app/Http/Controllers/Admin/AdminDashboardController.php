<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\Update;

class AdminDashboardController extends Controller
{
    /**
     * Admin dashboard — totals for updates and complaints.
     */
    public function index()
    {
        $recentComplaints = Complaint::latest()->take(8)->get();

        return view('admin.dashboard', [
            'updatesCount' => Update::count(),
            'publishedCount' => Update::published()->count(),
            'draftCount' => Update::where('status', 'draft')->count(),
            'complaintsCount' => Complaint::count(),
            'newComplaints' => Complaint::where('status', 'new')->count(),
            'inProgress' => Complaint::where('status', 'in_progress')->count(),
            'resolved' => Complaint::whereIn('status', ['resolved', 'closed'])->count(),
            'categories' => Category::withCount('updates')->orderByDesc('updates_count')->get(),
            'recentComplaints' => $recentComplaints,
        ]);
    }
}
