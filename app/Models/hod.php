<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class hod extends Model
{
    use HasFactory;
    protected $fillable = ['employee_id','hod','department','status'];
     public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // A HOD belongs to a department
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}