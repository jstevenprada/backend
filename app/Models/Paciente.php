<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    use HasFactory;
    protected $table = 'paciente';
    protected $fillable = [
        'tipo_documento',
        'documento',
        'nombre',
        'fecha_nacimiento',
        'tipo',
        'modelo',
        'genero',
        'CIE10',
        'telefono'
    ];
    public $timestamps = false;
    protected $appends = ['nombre_formateado'];

    public function getNombreFormateadoAttribute()
    {
        $lowercaseName = mb_strtolower($this->nombre, 'UTF-8');
        return mb_convert_case($lowercaseName, MB_CASE_TITLE, 'UTF-8');
        // return ucwords(strtolower($this->nombre));
    }

    public function tratamientos()
    {
        return $this->hasMany(PacienteTratamiento::class, 'paciente_id');
    }

    public function tratamientoActivo()
    {
        return $this->hasOne(PacienteTratamiento::class, 'paciente_id')->where('activo', true);
    }
}
