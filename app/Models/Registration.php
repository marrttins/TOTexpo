<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'organization',
        'job_title',
        'ticket_type',
        'notes',
        'reference_code',
        'status',
    ];
}
