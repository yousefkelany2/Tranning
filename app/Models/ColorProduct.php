<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ColorProduct extends Model
{
    use HasFactory , SoftDeletes;
    protected $table = 'color_products';
     protected $dates = ['deleted_at'];


     protected $fillable = [
        'product_id',
        'color_id',
    ];
}
