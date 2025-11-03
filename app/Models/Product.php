<?php

namespace App\Models;

use App\Models\Color;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory, SoftDeletes;
    protected $dates = ['deleted_at'];


    protected $fillable = [
        'title_en',
        'title_ar',
        'image',
        'active',
        'isdefault',
        'batch_id',
    ];

    public function colors()
    {
        return $this->belongsToMany(Color::class, 'color_products');
    }
}
