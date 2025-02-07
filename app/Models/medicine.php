<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class medicine extends Model
{
    use HasFactory;
    protected $fillable = [
        'medicine_name',
        'medicine_code',
        'category',
        'description',
        'brand',
        'price',
        'purchase_price',
        'stock_quantity',
        'expiration_date',
        'supplier_name',
        'dosage',
    ];
}
