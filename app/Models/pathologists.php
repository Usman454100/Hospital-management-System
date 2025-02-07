<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pathologists extends Model
{
    use HasFactory;
    protected $fillable = [
        'patient_name',
        'email',
        'phone',
        'cnic',
        'age',
        'gender',
        'address',
        'report',
        'discount',
        'price',
        'date',
    ];
    protected $casts = [
        'report' => 'array'
    ];
}
