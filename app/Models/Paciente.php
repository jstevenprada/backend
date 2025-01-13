<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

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
    protected $appends = ['nombre_formateado', 'nombre_full', 'edad'];

    public function getEdadAttribute()
    {
        return Carbon::parse($this->fecha_nacimiento)->age;
    }

    public function getNombreFullAttribute()
    {
        $lowercaseName = mb_strtolower($this->nombre, 'UTF-8');
        $formatedName = mb_convert_case($lowercaseName, MB_CASE_TITLE, 'UTF-8');
        return $formatedName.' - '.$this->tipo_documento.' '.$this->documento;
    }

    public function getNombreFormateadoAttribute()
    {
        $lowercaseName = mb_strtolower($this->nombre, 'UTF-8');
        return mb_convert_case($lowercaseName, MB_CASE_TITLE, 'UTF-8');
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
