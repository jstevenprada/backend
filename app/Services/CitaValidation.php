<?php

namespace App\Services;

use Illuminate\Support\Facades\Validator;

class CitaValidation
{

    public function validateSave(array $data)
    {
        $data['fecha_hora'] = $data['fecha'].' '.$data['hora'];

        $validator = Validator::make($data, [
            'id_paciente' => 'required|exists:paciente,id',
            'tipo' => 'required|in:Valoración,Control,Aparato Ortopedia,Entrega Retenedores,Montaje Ortodoncia,Reagendamiento,Adaptación Aparato',
            'tipo2' => 'nullable|string',
            'fecha' => 'required|date',
            'hora' => 'required|date_format:H:i,date_format:H:i:s',
            'duracion' => 'required|integer',
            // 'hora' => [
            //     'required',
            //     'date_format:H:i',
            //     function ($attribute, $value, $fail) {
            //         $timeParts = explode(':', $value);
            //         $minutes = (int) $timeParts[1];

            //         // Verificar si los minutos son diferentes de 00 o 30
            //         if ($minutes !== 0 && $minutes !== 30) {
            //             $fail('La hora debe estar en un intervalo de media hora (por ejemplo, 8:00, 8:30, 9:00).');
            //         }
            //     },
            // ],
            'fecha_hora' => [
                function ($attribute, $value, $fail) use ($data) {
                    $exists = \DB::table('cita')
                        ->where('fecha', $data['fecha'])
                        ->where('hora', $data['hora'])
                        ->exists();

                    if ($exists) {
                        $fail('La combinación de fecha y hora ya existe en la base de datos.');
                    }
                },
            ],
        ]);

        return $validator;
    }

    public function validateUpdate(array $data)
    {
        $data['fecha_hora'] = $data['fecha'].' '.$data['hora'];

        $validator = Validator::make($data, [
            'id' => 'required|exists:cita,id',
            'id_paciente' => 'required|exists:paciente,id',
            'tipo' => 'required|in:Valoración,Control,Aparato Ortopedia,Entrega Retenedores,Montaje Ortodoncia,Reagendamiento,Adaptación Aparato',
            'tipo2' => 'nullable|string',
            'fecha' => 'required|date',
            'hora' => 'required|date_format:H:i,date_format:H:i:s',
            'duracion' => 'required|integer',
            'fecha_hora' => [
                function ($attribute, $value, $fail) use ($data) {
                    $exists = \DB::table('cita')
                        ->where('fecha', $data['fecha'])
                        ->where('hora', $data['hora'])
                        ->where('id', '<>', $data['id']) // Excluir el registro actual
                        ->exists();

                    if ($exists) {
                        $fail('La combinación de fecha y hora ya existe en la base de datos.');
                    }
                },
            ],
        ]);

        return $validator;
    }
}