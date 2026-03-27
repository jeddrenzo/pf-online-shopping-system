<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'productName',
        'slug',
        'description',
        'price',
        'isFeatured',
        'image',
        'countInStock'
    ];

    protected $table = 'products'; //automatic by default
}
