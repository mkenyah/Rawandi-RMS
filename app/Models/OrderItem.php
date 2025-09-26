<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
      protected $fillable = [
        'order_id',
        'item_type',
        'item_id',
        'custom_name',
        'description',
        'quantity',
        'price',
    ];

    // Each order item belongs to an order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Polymorphic product relationship (works with both MenuItem and Drink)
    public function product()
    {
        return $this->morphTo(__FUNCTION__, 'item_type', 'item_id');
    }

    // 🔹 Accessor for friendly name
    public function getItemNameAttribute()
    {
        if ($this->product) {
            return $this->product->name;
        }

        // For custom/manual items
        return $this->description ?? $this->custom_name ?? 'Unknown Item';
    }
}
