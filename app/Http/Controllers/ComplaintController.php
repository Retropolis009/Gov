<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\UnionCommittee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ComplaintController extends Controller
{
    /**
     * Show the complaint centre: "New complaint" + "Check status".
     */
    public function create()
    {
        return view('complaint', [
            'unionCommittees' => UnionCommittee::ordered()->get(),
            'problemTypes' => $this->problemTypes(),
            'statusResult' => session('status_result'),
            'statusError' => null,
        ]);
    }

    /**
     * Store a new complaint and return its ticket number.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'mobile' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'problem_type' => ['required', 'string', 'max:120'],
            'block_no' => ['required', 'integer', 'min:1', 'max:22'],
            'union_committee_id' => ['nullable', 'integer', 'exists:union_committees,id'],
            'address' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:4000'],
            'photo' => ['nullable', 'file', 'image', 'max:8192'],
        ], [
            'mobile.regex' => 'The mobile number format is not valid.',
            'photo.max' => 'The photo may not be greater than 8 MB.',
        ]);

        $complaint = new Complaint([
            'name' => $data['name'],
            'mobile' => Str::of($data['mobile'])->replace(' ', '')->value(),
            'problem_type' => $data['problem_type'],
            'block_no' => $data['block_no'],
            'union_committee_id' => $data['union_committee_id'] ?? null,
            'address' => $data['address'],
            'description' => $data['description'],
            'status' => 'new',
        ]);

        if ($request->hasFile('photo')) {
            $complaint->photo_path = $request->file('photo')->store('complaints', 'public');
        }

        $complaint->save();
        $complaint->assignTicketNumber();

        return back()->with([
            'ticket_success' => $complaint->ticket_no,
            'status_result' => $complaint,
        ]);
    }

    /**
     * Look up a complaint by ticket number + mobile number.
     */
    public function track(Request $request)
    {
        $data = $request->validate([
            'ticket_no' => ['required', 'string', 'max:30'],
            'mobile' => ['required', 'string', 'max:20'],
        ]);

        $complaint = Complaint::where('ticket_no', 'like', trim($data['ticket_no']))
            ->where('mobile', 'like', '%'.trim(Str::of($data['mobile'])->replace(' ', '')).'%')
            ->first();

        return view('complaint', [
            'unionCommittees' => UnionCommittee::ordered()->get(),
            'problemTypes' => $this->problemTypes(),
            'statusResult' => $complaint,
            'statusError' => $complaint ? null : 'No complaint found for that ticket number and mobile number.',
        ])->withInput();
    }

    /**
     * The "Type of problem" options shown in the form.
     *
     * @return array<string, string>
     */
    private function problemTypes(): array
    {
        return [
            'Roads & footpaths' => 'Roads & footpaths — سڑک اور فٹ پاتھ',
            'Water supply' => 'Water supply — پانی کی فراہمی',
            'Sewerage & drains' => 'Sewerage & drains — سیوریج اور نالے',
            'Garbage & cleanliness' => 'Garbage & cleanliness — کچرا اور صفائی',
            'Street lights' => 'Street lights — اسٹریٹ لائٹس',
            'Parks & playgrounds' => 'Parks & playgrounds — پارک اور کھیل کے میدان',
            'Schools' => 'Schools — اسکول',
            'Health' => 'Health — صحت',
            'Encroachment' => 'Encroachment — تجاوزات',
            'Other' => 'Other — دیگر',
        ];
    }
}
