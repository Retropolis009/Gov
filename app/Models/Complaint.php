<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Complaint extends Model
{
    use HasFactory;

    public const STATUSES = [
        'new' => 'New · نئی',
        'in_progress' => 'In progress · زیرِ عمل',
        'resolved' => 'Resolved · حل شدہ',
        'closed' => 'Closed · بند',
    ];

    protected $fillable = [
        'ticket_no',
        'name',
        'mobile',
        'problem_type',
        'block_no',
        'union_committee_id',
        'address',
        'description',
        'photo_path',
        'status',
        'admin_notes',
        'resolved_at',
    ];

    protected $casts = [
        'block_no' => 'integer',
        'resolved_at' => 'datetime',
    ];

    /**
     * Union committee selected on the complaint (optional).
     */
    public function unionCommittee(): BelongsTo
    {
        return $this->belongsTo(UnionCommittee::class);
    }

    public function scopeSearch($query, ?string $term)
    {
        if ($term === null || trim($term) === '') {
            return $query;
        }

        $term = trim($term);

        return $query->where(function ($q) use ($term) {
            $q->where('ticket_no', 'like', "%{$term}%")
                ->orWhere('name', 'like', "%{$term}%")
                ->orWhere('mobile', 'like', "%{$term}%")
                ->orWhere('address', 'like', "%{$term}%");
        });
    }

    public function scopeStatus($query, ?string $status)
    {
        if ($status && array_key_exists($status, self::STATUSES)) {
            $query->where('status', $status);
        }

        return $query;
    }

    /**
     * Generate a ticket number such as TMC-26-00042 after insert.
     */
    public function assignTicketNumber(): void
    {
        $this->ticket_no = sprintf('TMC-%s-%05d', date('y'), $this->id);
        $this->save();
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
