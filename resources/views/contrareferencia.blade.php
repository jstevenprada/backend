<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formato Contrarreferencia de Pacientes</title>
    <style>
        body {
            font-family: Verdana, sans-serif;
            font-size: 9.5px;
            margin: 0;
            padding: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .top-y {
            border-top: 1px solid #000;
            border-right: 1px solid #000;
            border-left: 1px solid #000;
        }
        .bold-center-color {
            font-weight: bold;
            text-align: center;
            background-color: #B7E901;
        }
        .bold-center {
            font-weight: bold;
            text-align: center;
        }
        .bold-left-color {
            font-weight: bold;
            text-align: left;
            background-color: #B7E901;
        }
        .padding5 {
            padding: 5px;
        }
        .centered {
           text-align: center; 
        }
        .footer-text {
            font-family: Verdana, sans-serif;
            font-size: 7px;
        }
        .m-bottom {
            border-bottom: 1px solid #000;
        }
    </style>
</head>
<body>
        <table>
            <thead>
                <table class="bold-center"> 
                <tr>
                    <td rowspan="3" class="top-y">
                        <img src="{{ public_path('img/logo_ecopetrol.png') }}" width="100%" height="30px">
                    </td>
                    <td colspan="3" class="top-y padding5">FORMATO ESTANDARIZADO DE CONTRAREFERENCIA DE PACIENTES</td>
                </tr>
                <tr>
                    <td colspan="3" class="top-y">GESTIÓN DE SALUD INTEGRAL <br>
                        DIRECCIÓN DE HSE
                    </td>
                </tr>
                <tr>
                    <td class="top-y">GSI-F-057</td>
                    <td class="top-y">
                        Elaborado <br>
                        17/12/2014
                    </td>
                    <td class="top-y">
                        Versión: <br>
                        1
                    </td>
                </tr>
                </table>
            </thead>
            <tbody>
                <table>
                    <tr>
                        <td colspan="3" rowspan="2" class="top-y"></td> 
                        <td class="bold-center-color top-y padding5" width="220px">Referencia No.</td>
                    </tr>
                    <tr>
                        <td class="top-y">&nbsp;</td>
                    </tr>
                </table>
                <table>
                    <tr>
                        <td class="bold-center-color top-y">Nombres y Apellidos</td>
                        <td class="bold-center-color top-y" width="70px">Sexo</td>
                        <td class="bold-center-color top-y" width="90px">Tipo Identificación</td>
                        <td class="bold-center-color top-y" width="150px">No. Identificación</td>
                    </tr>
                    <tr>
                        <td class="top-y centered">{{ $paciente->nombre_formateado }}</td>
                        <td class="top-y centered">{{ $paciente->genero }}</td>
                        <td class="top-y centered">{{ $paciente->tipo_documento }}</td>
                        <td class="top-y centered">{{ $paciente->documento }}</td>
                    </tr>
                </table>
                <table>
                    <tr>
                        <td class="bold-left-color top-y" width="100px">
                            Teléfono <br>
                            Residencia/Celular:
                        </td>
                        <td class="top-y centered" width="170px">{{ $paciente->telefono }}</td>
                        <td class="bold-left-color top-y" width="50px">Edad:</td>
                        <td class="top-y centered">{{ $paciente->edad }}</td>
                        <?php
                            date_default_timezone_set('America/Bogota');
                            $fecha = date('Y-m-d');
                        ?>
                        <td class="bold-left-color top-y" width="163px">Fecha de Prestación:</td>
                        <td class="top-y centered" width="150px">{{ $fecha }}</td>
                    </tr>
                    <tr>
                        <td class="top-y" colspan="4"></td>
                        <td class="bold-left-color top-y padding5">Trabajador Incapacitado:</td>
                        <td class="top-y centered"> ____ SI   ____ NO</td>
                    </tr>
                </table>
                <table>
                    <tr>
                        <td class="bold-left-color top-y" width="270px">
                            Contraremitido (Medicina General o <br>
                            Especializada):
                        </td>
                        <td class="top-y"></td>
                    </tr>
                </table>
                <table>
                    <tr>
                        <td class="bold-center-color top-y padding5">SUBJETIVO DEL PACIENTE</td>
                    </tr>
                    <tr>
                        <td class="top-y padding5">
                            {{ $subjetivo }}
                            <br>
                            <br>
                            <br>
                            <br>
                        </td>
                    </tr>
                    <tr>
                        <td class="bold-center-color top-y padding5">HALLAZGOS</td>
                    </tr>
                    <tr>
                        <td class="top-y padding5">
                            {{ $hallazgos }}
                            <br>
                            <br>
                            <br>
                            <br>
                        </td>
                    </tr>
                    <tr>
                        <td class="bold-center-color top-y padding5">ANÁLISIS Y DIAGNÓSTICO</td>
                    </tr>
                    <tr>
                        <td class="top-y padding5">
                            {{ $analisis }}
                            <br>
                            <br>
                            <br>
                            <br>
                        </td>
                    </tr>
                    <tr>
                        <td class="bold-center-color top-y padding5">PLAN DE TRATAMIENTO Y EXÁMENES COMPLEMENTARIOS</td>
                    </tr>
                    <tr>
                        <td class="top-y padding5">
                            {{ $plan }}
                            <br>
                            <br>
                            <br>
                            <br>
                        </td>
                    </tr>
                </table>
            </tbody>
            <tfoot>
                <table>
                    <tr>
                        <td class="bold-center-color top-y padding5">FIRMA Y SELLO DEL PROFESIONAL</td>
                    </tr>
                    <tr>
                        <td class="top-y centered">
                            <img src="{{ public_path('img/firma_sin_fondo_RB.png') }}" width="300px" height="200px">
                        </td>
                    </tr>
                    <tr>
                        <td class="top-y m-bottom footer-text padding5">
                            Todos los derechos reservados para Ecopetrol S.A. Ninguna reproducción externa copia o transmisión digital de esta publicación puede ser hecha sin permiso escrito. Ningún párrafo de esta publicación puede ser reproducido, copiado o transmitido digitalmente sin un consentimiento escrito o de acuerdo con las leyes que regulan los derechos de autor y con base en la regulación vigente.
                        </td>
                    </tr>
                </table>
            </tfoot>
        </table>
</body>
</html>
