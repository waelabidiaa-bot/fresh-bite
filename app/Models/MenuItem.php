<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = [
        'id',
        'name',
        'description',
        'price',
        'category_id',
        'restaurant_id',
        'image',
    ];
}
