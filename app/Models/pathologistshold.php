<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pathologistshold extends Model
{
    use HasFactory;
    protected $fillable = [
        'patient_name','email','phone','cnic','age','gender','address','recive_date','report'
    ];
    protected $casts = [
        'report' => 'array',
        'recive_date' => 'datetime', 
    ];
}
