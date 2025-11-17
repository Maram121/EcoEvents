<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $fillable = [
        'name',
        'type',
        'logo',
        'description',
        'email',
        'phone',
        'website',
        'address',
        'partnership_start_date',
        'partnership_end_date',
        'status',
    ];

    protected $casts = [
        'partnership_start_date' => 'date',
        'partnership_end_date' => 'date',
    ];
}
