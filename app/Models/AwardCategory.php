<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AwardCategory extends Model
{
    protected $fillable = [
        'name',
        'sector',
        'description',
        'past_winner',
        'year',
        'sort_order',
    ];
}
