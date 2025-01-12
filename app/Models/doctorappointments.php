<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class doctorappointments extends Model
{
    use HasFactory;
    protected $fillable = [
        'patient_name', 'email', 'phone', 'address', 'cnic', 'age', 'doctor_id',
        'fee', 'shift', 'slot', 'payment_mode', 'message',
    ];
    public function doctor()
    {
        return $this->belongsTo(doctoravailabilty::class, 'doctor_id');
    }
    
}
