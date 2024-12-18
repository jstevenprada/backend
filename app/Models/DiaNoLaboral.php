<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiaNoLaboral extends Model
{
    use HasFactory;
    protected $table = 'dias_no_laborales';
    protected $fillable = ['fecha'];
    public $timestamps = false;
}
