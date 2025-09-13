<?php

// product as catagory

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'price', 'image', 'stock'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
