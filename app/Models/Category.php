<?php

// category as book

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Category extends Model
{
    protected $fillable = [
        'name',
    ];
    public function products()
    {
        return $this->hasMany(related: Product::class);
    }
}
