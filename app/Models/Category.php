<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'name_ur',
        'accent',
    ];

    /**
     * Updates published under this department.
     */
    public function updates(): HasMany
    {
        return $this->hasMany(Update::class);
    }

    public function publishedUpdates(): HasMany
    {
        return $this->updates()->where('status', 'published');
    }
}
