<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sale extends Model
{
    use HasFactory;
    protected $fillable = [
        'cart',
        'total',
        'discount',
        'tax',
        'payment_type',
    ];

    protected $casts = [
        'cart' => 'array',  // Automatically cast the cart field to an array
    ];
}
