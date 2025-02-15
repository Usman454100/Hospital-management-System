<?php

namespace App\Models;

use App\Http\Livewire\Admins\Blocks;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class department extends Model
{
    use HasFactory;
 
    protected $fillable = [
        'department'
    ];
}
