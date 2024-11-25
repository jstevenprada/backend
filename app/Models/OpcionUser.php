<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpcionUser extends Model
{
    use HasFactory;
    protected $table = 'opcion_user';
    protected $fillable = [
        'id_opcion',
        'id_user'
    ];
    public $timestamps = false;
}
