<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
class doctorappointments extends Model 
{
    use HasFactory;
     protected $fillable = [
        'patient_name', 'email', 'phone', 'address', 'cnic', 'age', 'doctor_id',
        'shift', 'slot', 'fee', 'payment_mode', 'payment_status', 'payment_proof',
        'gender', 'discount', 'type', 'message', 'token',
    ];

    public function doctor()
    {
        return $this->belongsTo(DoctorAvailability::class, 'doctor_id');
    }

    public static function generateToken($doctor_id)
    {
        $today = Carbon::now()->format('Y-m-d');

        // Get the last token for today's date for the selected doctor
        $lastAppointment = self::where('doctor_id', $doctor_id)
            ->whereDate('created_at', $today)
            ->orderBy('token', 'desc')
            ->first();

        // If no token exists for today, start from 1
        return $lastAppointment ? $lastAppointment->token + 1 : 1;
    }
    
}
