<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class rooms extends Model
{
    use HasFactory,SoftDeletes;
    protected $fillable=[
        'block_id',
        'type',
        'room_no',
        'status'
];

    public function blocknamecode()
    {
        return $this->belongsTo(block::class, 'block_id');
    }

    public function beds()
    {
        return $this->hasMany(beds::class);
    }
}
