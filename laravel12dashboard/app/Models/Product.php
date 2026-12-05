<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'quantity',
        'featured_photo',
        'cateory_id'
    ];
    //protected $table = 'myproducts';
}
