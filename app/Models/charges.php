<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class charges extends Model
{
    use HasFactory;
    protected $fillable = ['charges_name','amount','is_active','description'];
}
