<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Drink extends Model
{
    use HasFactory;

    // Point to the correct table
    protected $table = 'drinks';

    // Mass assignable fields
     protected $fillable = [
        'name',
        'description',
        'category',
        'quantity',
        'price',
    ];
}
