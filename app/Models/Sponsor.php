<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sponsor extends Model
{
    protected $fillable = [
        'name',
        'tier',
        'logo_path',
        'website_url',
        'sort_order',
    ];
}
