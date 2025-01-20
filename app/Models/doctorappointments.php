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
        'fee', 'shift', 'slot', 'payment_mode', 'message','gender','discount','token',
    ];
    public function doctor()
    {
        return $this->belongsTo(doctoravailabilty::class, 'doctor_id');
    }
    public static function generateToken($doctor_id)
    {
        $today = Carbon::now()->format('Y-m-d');

        // Check if there are any tokens for the doctor today
        $lastAppointment = self::where('doctor_id', $doctor_id)
            ->whereDate('created_at', $today)
            ->orderBy('token', 'desc')
            ->first();

        // If no tokens exist for today, start from 1
        return $lastAppointment ? $lastAppointment->token + 1 : 1;
    }
    
}
