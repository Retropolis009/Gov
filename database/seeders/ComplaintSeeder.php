<?php

namespace Database\Seeders;

use App\Models\Complaint;
use App\Models\UnionCommittee;
use Illuminate\Database\Seeder;

class ComplaintSeeder extends Seeder
{
    /**
     * A couple of demo complaints so the admin inbox is not empty.
     */
    public function run(): void
    {
        $samples = [
            [
                'name' => 'Ahmed Raza',
                'mobile' => '03001234567',
                'problem_type' => 'Street lights',
                'block_no' => 9,
                'uc' => 6,
                'address' => 'Yaseenabad Commercial, Block 9',
                'description' => 'Street lights on the main commercial road have been out for two weeks.',
                'status' => 'new',
            ],
            [
                'name' => 'Sana Bibi',
                'mobile' => '03219876543',
                'problem_type' => 'Sewerage & drains',
                'block_no' => 3,
                'uc' => 7,
                'address' => 'Porbandar Colony, Block 3',
                'description' => 'Drain water is overflowing in front of the house after every supply cycle.',
                'status' => 'in_progress',
                'admin_notes' => 'Escalated to the water & sewerage section on 4 Dec 2026.',
            ],
        ];

        foreach ($samples as $sample) {
            $uc = UnionCommittee::where('uc_no', $sample['uc'])->first();

            $complaint = Complaint::updateOrCreate(
                ['mobile' => $sample['mobile'], 'address' => $sample['address']],
                [
                    'ticket_no' => 'TMC-26-00001',
                    'name' => $sample['name'],
                    'problem_type' => $sample['problem_type'],
                    'block_no' => $sample['block_no'],
                    'union_committee_id' => $uc?->id,
                    'address' => $sample['address'],
                    'description' => $sample['description'],
                    'status' => $sample['status'],
                    'admin_notes' => $sample['admin_notes'] ?? null,
                    'resolved_at' => $sample['status'] === 'resolved' ? now() : null,
                ]
            );

            if (str_starts_with($complaint->ticket_no, 'TMC-26-00001') && $complaint->id > 1) {
                $complaint->assignTicketNumber();
            }
        }
    }
}
