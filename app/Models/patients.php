<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Employee;
use App\Models\Block; 
class patients extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'patients';

    protected $fillable = [
        'patient_name', 'email', 'phone', 'address', 'cnic', 'age', 'gender',
        'doctor_id', 'block_id', 'disease', 'admit_date', 'room_no', 'bed_no', 'description', 'token',
        'discharge_date', 'discharge_status', 'home_treatment', 'other_notes',
        'death_date', 'guardian_name', 'death_report', 'death_picture',
        'referral_date', 'referral_hospital', 'referral_reason',
        'created_by', 'updated_by',
    ];

    protected $casts = [
        'admit_date' => 'datetime',
        'discharge_date' => 'datetime',
        'death_date' => 'date',
        'referral_date' => 'date',
        'discharge_status' => 'string',
    ];

    // Relationship with Doctor (Employee Table)
    public function doctor()
    {
        return $this->belongsTo(Employee::class, 'doctor_id');
    }

    // Relationship with Block 
    public function block()
    {
        return $this->belongsTo(Block::class, 'block_id');
    }
    
}
