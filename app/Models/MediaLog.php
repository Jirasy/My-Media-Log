<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MediaLog extends Model
{
    protected $fillable = [
        'media_item_id',
        'progress_label',
        'logged_at',
        'notes',
    ];

    protected $casts = [
        'logged_at' => 'date',
    ];

    public function mediaItem(): BelongsTo      
    {
        return $this->belongsTo(MediaItem::class);
    }
}
