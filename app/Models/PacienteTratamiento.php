<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PacienteTratamiento extends Model
{
    use HasFactory;
    protected $table = 'paciente_tratamiento';
    protected $fillable = [
        'paciente_id',
        'tipo',
        'activo',
        'paquete',
        'examen',
        'montaje',
        'aparato_nuevo',
        'oga_id',
        'fase1',
        'fase2',
        'fase3',
        'auditoria',
        'fase4',
        'CUATROXDOS',
    ];
    public $timestamps = false;

    protected $appends = ['fase_activa'];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }

    public function oga()
    {
        return $this->belongsTo(Oga::class, 'oga_id');
    }

    public function getFaseActivaAttribute()
    {
        $fases = [
            'Fase 1' => $this->fase1,
            'Fase 2' => $this->fase2,
            'Fase 3' => $this->fase3,
            'Fase 4' => $this->fase4,
        ];

        // Filtrar las fases que tienen fecha definida
        $fasesConFecha = array_filter($fases, fn($fecha) => !is_null($fecha));

        // Si no hay fechas definidas, retornar "ninguna"
        if (empty($fasesConFecha)) {
            return 'Ninguna';
        }

        // Obtener la fase con la fecha más reciente
        $faseActiva = array_key_last($fasesConFecha);

        return $faseActiva;
    }
}
