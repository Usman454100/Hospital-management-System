<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class payments extends Model
{
    use HasFactory;
    protected $fillable = ['patient_id','date','amount','payment_mode','description'];
    // Relation with Patient Table
    public function patient()
    {
        return $this->belongsTo(patients::class, 'patient_id');
    }
}
