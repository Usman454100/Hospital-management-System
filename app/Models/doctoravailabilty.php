<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class doctoravailabilty extends Model
{
    use HasFactory;
    protected $table = 'doctoravailabilties';
    protected $fillable = [
        'doctor_id', 
        'consultation_duration',  
        'shift', 
        'charge_type', 
        'amount',
        'room_assignment', 
        'specializations', 
        'schedule',
    ];
    protected $casts = [
        'schedule' => 'array',
    ];
}
