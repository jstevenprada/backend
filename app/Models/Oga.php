<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Oga extends Model
{
    use HasFactory;
    protected $table = 'oga';
    protected $fillable = [
        'nombre',
        'direccion',
        'ciudad',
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

}
