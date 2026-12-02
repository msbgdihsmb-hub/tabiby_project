<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'name',
        'specialty',
        'phone',
        'address',
        'area',
        'description',
        'rating',
        'image',
        'price',
        'reviews',
        'wait',
        'color',
        'letter',
    ];
}