<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpcionPerfil extends Model
{
    use HasFactory;
    protected $table = 'opcion_perfil';
    protected $fillable = [
        'id_opcion',
        'id_perfil'
    ];
    public $timestamps = false;
}
