<?php

namespace App\Models;
use App\Models\OrderItems;
use App\Enum\OrderStatus;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'city',
        'grand_total',
        'total_qty',
        'status',
        
    ];
    protected $casts = [
        'status' => OrderStatus::class, 
    ];

    public function user()
{
    return $this->belongsTo(User::class);
}

public function orderItems()
{
    return $this->hasMany(OrderItems::class, 'order_id');
}


}
