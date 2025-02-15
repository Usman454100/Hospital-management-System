<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class requestedAppointment extends Model
{
    use HasFactory,softDeletes;
    protected $fillable = [
        'patient_name',
        'patient_phone',
        'patient_age',
        'patient_gender',
        'patient_email',
        'appointment_date',
        'doctor_id',
        'shift',
        'amount',
        'room',
        'specialization',
        'slot',
        'description',
        'status',
    ];

    /**
     * Relationship with DoctorAvailability
     */
    public function doctor()
    {
        return $this->belongsTo(doctoravailabilty::class, 'doctor_id');
    }
}
