<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Update extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_ur',
        'title_en',
        'slug',
        'excerpt_ur',
        'excerpt_en',
        'body_ur',
        'body_en',
        'category_id',
        'block_no',
        'photo_count',
        'status',
        'published_at',
    ];

    protected $casts = [
        'block_no' => 'integer',
        'photo_count' => 'integer',
        'published_at' => 'date',
    ];

    /**
     * Department (roads, parks, schools …).
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Union committees this update belongs to.
     */
    public function unionCommittees(): BelongsToMany
    {
        return $this->belongsToMany(UnionCommittee::class, 'update_union_committee');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeLatestFirst($query)
    {
        return $query->orderByDesc('published_at')->orderByDesc('id');
    }

    /**
     * Human readable date, e.g. "3 Dec 2026".
     */
    public function getDisplayDateAttribute(): string
    {
        return optional($this->published_at)->format('j M Y') ?? '';
    }
}
