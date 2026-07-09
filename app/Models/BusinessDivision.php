<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessDivision extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'image',
        'is_active',
        'sort_order',
    ];
}