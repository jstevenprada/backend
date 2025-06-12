<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    use HasFactory;
    protected $table = 'cita';
        protected $fillable = [
        'id_paciente',
        'tipo',
        'tipo2',
        'fecha',
        'hora',
        'duracion',
        'asistencia',
        'procedimiento',
        'notas',
        'observacion',
        'acompañante'
    ];
    public $timestamps = false;

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'id_paciente');
    }
}
