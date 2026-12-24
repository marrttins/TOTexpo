<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConferenceSession extends Model
{
    protected $fillable = [
        'title',
        'description',
        'track',
        'start_time',
        'end_time',
        'speaker_name',
        'speaker_role',
        'stage',
        'sort_order',
    ];
}
