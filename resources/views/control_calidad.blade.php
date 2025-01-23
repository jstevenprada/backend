<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formato Control de Calidad</title>
    <style>
        body {
            font-family: Verdana, sans-serif;
            font-size: 14px;
            margin: 0;
            padding: 0;
        }
        table {
            width: 100%;
            padding: 10px;
            border: 1px solid #000;
            border-radius: 15px;
        }
        .centered {
           text-align: center; 
        }
        .righted {
           text-align: right;
        }
        .text-14 {
            font-family: Verdana, sans-serif;
            font-size: 16px;
        }
        .text-18 {
            font-family: Verdana, sans-serif;
            font-size: 22px;
        }
        .option-box {
            display: inline-block;
            width: 10px;
            height: 10px;
            border: 1px solid black;
            vertical-align: middle;
        }
        .without-border {
            border: none;
            padding: 0;
        }
        .bordered {
            border: 1px solid black;
        }
        .padding0 {
           padding: 0; 
        }
    </style>
</head>
<body>
    <table>
        <thead>
            <tr>
                <td>
                    <img src="{{ public_path('img/logo_ecopetrol.png') }}" width="170px" height="60px">
                </td>
                <td width="100%" class="text-14 centered">
                    <strong>REGIONAL DE SALUD CENTRAL</strong><br>
                    UNIDAD DE SALUD DE APIAY
                </td>
            </tr>
            <tr>
                <td colspan="2" class="text-18 centered"><strong>CONTROL DE CALIDAD</strong></td>
            </tr>
        </thead>
        <tbody>
            <br>
                <?php
                    date_default_timezone_set('America/Bogota');
                    $fecha = date('Y-m-d');
                ?>
            <tr>
                <td colspan="2"><strong>FECHA:</strong> {{ $fecha }}</td>
            </tr>
            <tr>
                <td colspan="2">
                    <strong>PACIENTE:</strong> {{ $paciente->nombre }}
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <strong>REG:</strong>{{ $paciente->documento }}
                </td>
            </tr>
            <tr>
                <td colspan="2"><strong>ODONTÓLOGO TRATANTE&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;DR:</strong> RICARDO BELTRÁN</td>
            </tr>
            <tr>
                <td colspan="2">
                    <strong>ODONTÓLOGO ASESOR
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    DR:</strong>
                    {{ $paciente->tratamientos->first()->oga->nombre }}
                </td>
            </tr>
            <br>
            <tr>
                <td colspan="2">
                    <strong>CLASE DE TRATATIMIENTO A EVALUAR:</strong>
                    &nbsp;
                    <div class="option-box"></div> ORTODONCIA
                </td>
            </tr>
            <br>
            <tr>
                <td colspan="2">
                    <strong>SIRVASE VALORAR:</strong>
                    <br>
                    @if($fase === 'Fase 2')
                    Objetivos alcanzados en Fase 1 <br>
                    <ul>
                        <li>Corregir discrepancias verticales nivelando los arcos.</li>
                        <li>Alineación.</li>
                        <li>Corregir versiones.</li>
                        <li>Corregir posición axial de los molares puede encontrarse sin finalizar.</li>
                        <li>Corregir distalizaciones.</li>
                        <li>Corregir transversalmente los arcos puede encontrarse sin finalizar.</li>
                        <li>Determinar posición anteroposterior de los incisivos.</li>
                        <li>Puede esperarse que los molares no hayan verticalizado totalmente, así como haberse corregido totalmente la transversalidad de los arcos.</li>
                    </ul>
                    @elseif($fase === 'Fase 3')
                    Objetivos alcanzados en Fase 2 <br>
                    <ul>
                        <li>Retracción de caninos y de anteriores puede encontrarse sin finalizar.</li>
                        <li>Corrección de lineas medias.</li>
                        <li>Cierre de epsacios de extracciones.</li>
                        <li>Lograr clase I molar.</li>
                        <li>Obtención clase I canina.</li>
                        <li>Corrección de las relaciones entre los molares.</li>
                        <li>Distoinclinación de molares superiores e inferiores para uso de elásticos.</li>
                        <li>Corregir mordidas cruzadas.</li>
                        <li>Cierre de diastemas.</li>
                    </ul>
                    @elseif($fase === 'Fase 4')
                    Objetivos alcanzados en Fase 3 <br>
                    <ul>
                        <li>Obtener paralelismo radicular especialmente en los lugares de las extracciones.</li>
                        <li>Posiciones axiales adecuadas.</li>
                        <li>Acople de dientes anteriores.</li>
                        <li>Guía anterior.</li>
                        <li>Desoclusiones.</li>
                        <li>Relaciones canina y molar clase I.</li>
                        <li>Buscar la desoclusión de segundos molares superiores e inferiores.</li>
                        <li>Engranaje de oclusión del arco dentario superior e inferior.</li>
                        <li>Lograr un asentamiento final de la oclusión corregida.</li>
                        <li>Torques radiculares.</li>
                    </ul>
                    @endif
                    <br>
                    <span class="text-14">Se solicita autorización a {{ $fase }}</span>
                    
                    <br>
                    <br>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <strong>CONCEPTO ODONTÓLOGO ASESOR:</strong>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                </td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2">
                    <table width="100%" class="without-border">
                        <tr>
                            <td>
                                <strong>SE AUTORIZA PASAR CUENTA:</strong>
                                <br>
                                SI <div class="option-box"></div>
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                NO <div class="option-box"></div> 
                            </td>
                        </tr>
                        <tr>
                            <td width="100%">
                                <img src="{{ public_path('img/firma_sin_fondo_RB.png') }}" width="300px" height="100px">
                                ____________________________________<br>
                                FIRMA ODONTÓLOGO <br>
                                TRATANTE
                            </td>
                            <td class="righted" width="100%">
                                <br>
                                <br>
                                <br>
                                <br>
                                <br>
                                <br>
                                ____________________________________<br>
                                FIRMA ODONTÓLOGO <br>
                                ASESOR
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
