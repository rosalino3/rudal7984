<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialActivity extends Model
{
    protected $fillable = [
        'title',
        'date',
        'description',
        'images',
        'beneficiaries',
        'is_published',
    ];

    protected $casts = [
        'images' => 'array',
        'date' => 'date',
    ];
}
