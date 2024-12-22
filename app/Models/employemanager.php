<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class employemanager extends Model
{
    use HasFactory;
    protected  $fillable = 
    [
            'role', 
            'department', 
            'specialist', 
            'first_name', 
            'last_name', 
            'father_name', 
            'gender', 
            'marital_status', 
            'blood_group',
            'date_of_birth',
            'date_of_joining',
            'phone',
            'emergency_contact',
            'email',
            'photo',
            'current_address',
            'qualification',
            'work_experience',
            'specialization',
            'note',
            'cnic_no',
            'basic_salary',
            'contract_type',
            'work_shift_hours',
    ];
}
