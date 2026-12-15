<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'id',
        'adress_id',
        'MenuItem_id',
        'status',
        
    ];
}
