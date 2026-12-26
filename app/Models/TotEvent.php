<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TotEvent extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'subtitle',
        'category',
        'date_label',
        'time_label',
        'venue',
        'image_path',
        'summary',
        'description',
        'highlights',
        'value_proposition',
        'external_url',
        'accent_color',
        'sort_order',
    ];

    public function galleryImages(): HasMany
    {
        return $this->hasMany(TotEventImage::class, 'tot_event_id')->orderBy('sort_order')->orderBy('id');
    }
}
