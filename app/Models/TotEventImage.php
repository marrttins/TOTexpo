<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TotEventImage extends Model
{
    protected $fillable = [
        'tot_event_id',
        'image_path',
        'caption',
        'sort_order',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(TotEvent::class, 'tot_event_id');
    }
}
