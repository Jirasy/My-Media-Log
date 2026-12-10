<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MediaItem extends Model
{
    protected $fillable = [
        'title',
        'category',
        'status',
        'rating',
        'notes',
    ];

    public function logs(): HasMany
    {   
        return $this->hasMany(MediaLog::class)->latest('logged_at');
    }
}
