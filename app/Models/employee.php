<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class employee extends Model
{
    use HasFactory;
    protected $fillable = [
            'position', 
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
            'casual_leave',
            'annual_leave',
            'sick_leave',
            'maternity_leave',
            'paternity_leave',
            'account_title',
            'bank_account',
            'bank_name',
            'branch_code',
            'bank_branch',
            'resume_file',
            'resignation_letter',
            'joining_letter'
    ];
    public function attendances()
{
    return $this->hasMany(EmployeeAttendance::class);
}
public function department() 
    {
        return $this->belongsTo(Department::class);
    }

    // An employee can be assigned to one HOD
    public function hod()
    {
        return $this->hasOne(Hod::class);
    }
}
