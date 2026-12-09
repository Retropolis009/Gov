<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class UnionCommittee extends Model
{
    use HasFactory;

    protected $fillable = [
        'uc_no',
        'name',
        'slug',
        'name_ur',
        'chairman',
        'vice_chairman',
    ];

    protected $casts = [
        'uc_no' => 'integer',
    ];

    /**
     * Updates tagged with this union committee.
     */
    public function updates(): BelongsToMany
    {
        return $this->belongsToMany(Update::class, 'update_union_committee');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('uc_no');
    }
}
