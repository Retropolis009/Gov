<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;

class AdminComplaintController extends Controller
{
    /**
     * Complaint inbox — filter by status, problem type or keyword.
     */
    public function index(Request $request)
    {
        $query = Complaint::with('unionCommittee')->latest();

        $query->search($request->input('q'))
            ->status($request->input('status'));

        if ($request->filled('type')) {
            $query->where('problem_type', $request->input('type'));
        }

        if ($request->filled('block')) {
            $query->where('block_no', (int) $request->input('block'));
        }

        return view('admin.complaints.index', [
            'complaints' => $query->paginate(15)->withQueryString(),
            'statuses' => Complaint::STATUSES,
        ]);
    }

    /**
     * Single complaint with status controls.
     */
    public function show(Complaint $complaint)
    {
        $complaint->load('unionCommittee');

        return view('admin.complaints.show', [
            'complaint' => $complaint,
            'statuses' => Complaint::STATUSES,
        ]);
    }

    /**
     * Change the status / add an internal note.
     */
    public function updateStatus(Request $request, Complaint $complaint)
    {
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', array_keys(Complaint::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:4000'],
        ]);

        $complaint->fill($data);

        if ($data['status'] === 'resolved' && ! $complaint->resolved_at) {
            $complaint->resolved_at = now();
        }

        $complaint->save();

        return back()->with('status', 'Complaint updated.');
    }
}
