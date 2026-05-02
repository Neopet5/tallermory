<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_id',
        'user_id',
        'service_type',
        'is_urgent',
        'items',
        'total',
        'advance',
        'delivery_date',
        'status'
    ];

    protected $casts = [
        'items' => 'array',
        'is_urgent' => 'boolean',
        'delivery_date' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}