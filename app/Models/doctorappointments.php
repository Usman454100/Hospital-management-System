<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class doctorappointments extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'email',
        'password',
        'address',
        'doctor_id',
        'message',
        'time'
    ];
    public function employee()
    {
        return $this->belongsTo(employee::class);
    }
}
