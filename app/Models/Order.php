<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'table_id',
        'user_id',
        'customer_name',
        'type',
        'status',
        'total_price',
    ];

    // 🔹 Each order has many order items
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // 🔹 Relation to table (dining table, not DB table)
    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    // 🔹 Relation to the waiter/employee who created it
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔹 Link to customer (if you’re storing customer separately)
    public function customer()
    {
        return $this->hasOne(Customer::class, 'order_id');
    }


}
