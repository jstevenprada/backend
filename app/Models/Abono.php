<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Abono extends Model
{
    use HasFactory;
    protected $table = 'abono';
    protected $fillable = ['id_paciente','valor','fecha','descripcion'];
    public $timestamps = false;

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'id_paciente');
    }
}
