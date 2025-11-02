<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class beds extends Model
{
    use HasFactory;
    protected $fillable = [
        'block_id',
        'type',
        'room_no', 
        "bed_no",
        "status",
    ]; 
    public function blocknamecode()
    {
        return $this->belongsTo(block::class,'block_id');
    }
}
