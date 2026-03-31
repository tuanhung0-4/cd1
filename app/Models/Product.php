<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Thêm dòng này vào trong class
    protected $fillable = [
        'name', 
        'price', 
        'quantity', 
        'category'
    ];
}