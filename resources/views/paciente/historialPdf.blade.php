<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial Clínico - {{ $paciente->nombre_paciente }} {{ $paciente->apellido_paciente }}</title>
    @php
        $__temaPdf = $temaSucursal ?? \App\Models\ConfiguracionSucursal::obtener();
        $__pdfPrimario = $__temaPdf->color_primario ?? '#01a9ac';
        $__pdfOscuro = $__temaPdf->color_primario_hover ?? '#006f72';
    @endphp
    <style>
        @page {
            size: letter portrait;
            margin: 14mm 13mm 15mm 13mm;
        }

        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            font-size: 9px;
            color: #222;
            margin: 0;
            padding: 0;
            line-height: 1.32;
        }

        .doc-header {
            width: 100%;
            border-bottom: 2.5px solid {{ $__pdfPrimario }};
            padding-bottom: 8px;
            margin-bottom: 12px;
        }

        .doc-header td {
            vertical-align: middle;
        }

        .clinic-logo {
            max-height: 52px;
            max-width: 190px;
        }

        .clinic-name {
            font-size: 13px;
            font-weight: bold;
            color: {{ $__pdfPrimario }};
            margin: 0 0 2px 0;
        }

        .doc-title {
            font-size: 14px;
            font-weight: bold;
            color: #1f2d3d;
            margin: 0;
            text-align: right;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .doc-meta {
            font-size: 8.5px;
            color: #666;
            text-align: right;
            margin-top: 3px;
        }

        .section-box {
            border: 1px solid #cfd8dc;
            border-radius: 3px;
            margin-bottom: 12px;
            overflow: hidden;
        }

        .section-title {
            background-color: #eef6f6;
            border-bottom: 1px solid #cfd8dc;
            color: {{ $__pdfOscuro }};
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 5px 8px;
            letter-spacing: 0.3px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 4px 8px;
            border-bottom: 1px solid #edf2f4;
            vertical-align: top;
        }

        .info-table tr:last-child td {
            border-bottom: none;
        }

        .field-label {
            font-weight: bold;
            color: #455a64;
            font-size: 8.3px;
            text-transform: uppercase;
            display: block;
            margin-bottom: 1px;
        }

        .field-value {
            color: #212121;
            font-size: 9.3px;
            word-wrap: break-word;
        }

        .consultas-heading {
            font-size: 10.5px;
            font-weight: bold;
            color: #1f2d3d;
            text-transform: uppercase;
            border-left: 4px solid {{ $__pdfPrimario }};
            padding: 3px 8px;
            margin: 12px 0 8px 0;
            background-color: #f7fafb;
        }

        .consulta-card {
            border: 1px solid #cfd8dc;
            margin-bottom: 8px;
            page-break-inside: avoid;
        }

        .consulta-header {
            width: 100%;
            border-collapse: collapse;
            background-color: {{ $__pdfPrimario }};
            color: #ffffff;
            page-break-after: avoid;
        }

        .consulta-header td {
            padding: 5px 8px;
            font-size: 9.2px;
            vertical-align: middle;
        }

        .consulta-num {
            font-weight: bold;
            font-size: 10px;
        }

        .badge-estado {
            background-color: #ffffff;
            color: {{ $__pdfOscuro }};
            font-weight: bold;
            font-size: 7.8px;
            padding: 1px 5px;
            border-radius: 2px;
            text-transform: uppercase;
        }

        .vitals-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #f9fbfc;
            border-bottom: 1px solid #dde4e8;
            page-break-inside: avoid;
        }

        .vitals-table th {
            font-size: 7.6px;
            font-weight: bold;
            color: #546e7a;
            text-transform: uppercase;
            padding: 4px 5px;
            border-right: 1px solid #e6ecef;
            border-bottom: 1px solid #e6ecef;
            text-align: center;
        }

        .vitals-table td {
            font-size: 9px;
            color: #1f2d3d;
            font-weight: bold;
            padding: 4px 5px;
            border-right: 1px solid #e6ecef;
            text-align: center;
        }

        .vitals-table th:last-child,
        .vitals-table td:last-child {
            border-right: none;
        }

        .detail-table {
            width: 100%;
            border-collapse: collapse;
        }

        .detail-table td {
            padding: 3.5px 8px;
            border-top: 1px solid #edf2f4;
            vertical-align: top;
        }

        .alert-row {
            background-color: #fdf3f2;
        }

        .alert-label {
            color: #b71c1c;
        }

        .sub-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 3px;
            page-break-inside: avoid;
        }

        .sub-table th {
            background-color: #eceff1;
            color: #37474f;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            text-align: left;
            padding: 3px 6px;
            border: 1px solid #cfd8dc;
        }

        .sub-table td {
            font-size: 8.6px;
            color: #212121;
            padding: 3px 6px;
            border: 1px solid #cfd8dc;
            vertical-align: top;
        }

        .doc-tag {
            display: inline-block;
            background-color: #e0f2f1;
            color: #00695c;
            border: 1px solid #b2dfdb;
            font-size: 8px;
            padding: 2px 6px;
            border-radius: 2px;
            margin-right: 4px;
            margin-top: 2px;
        }

        .empty-state {
            border: 1px dashed #b0bec5;
            padding: 18px;
            text-align: center;
            color: #607d8b;
            font-size: 10px;
            margin-top: 10px;
        }

        .footer {
            position: fixed;
            bottom: -10mm;
            left: 0;
            right: 0;
            height: 8mm;
            border-top: 1px solid #cfd8dc;
            font-size: 7.5px;
            color: #78909c;
            padding-top: 3px;
        }

        .page-number:after {
            content: "Página " counter(page);
        }

        .keep-together {
            page-break-inside: avoid;
        }

        .muted {
            color: #78909c;
        }
    </style>
</head>
<body>
    @php
        $edadTexto = '—';
        $fechaNacTexto = '—';
        if (!empty($paciente->fecha_nacimiento_paciente)) {
            $fechaNac = \Carbon\Carbon::parse($paciente->fecha_nacimiento_paciente);
            $fechaNacTexto = $fechaNac->format('d/m/Y');
            $diff = $fechaNac->diff(\Carbon\Carbon::now());
            if ($diff->y >= 2) {
                $edadTexto = $diff->y . ' años';
            } elseif ($diff->y === 1) {
                $edadTexto = '1 año';
            } elseif ($diff->m >= 1) {
                $edadTexto = $diff->m . ' meses ' . $diff->d . ' días';
            } else {
                $edadTexto = $diff->d . ' días';
            }
        }
        $val = function ($v) {
            return (isset($v) && trim((string) $v) !== '') ? $v : '—';
        };
    @endphp

    <div class="footer">
        <table style="width:100%; border-collapse:collapse;">
            <tr>
                <td style="text-align:left; width:80%;">
                    Centro Médico Coralis — {{ $paciente->nombre_paciente }} {{ $paciente->apellido_paciente }} ({{ $paciente->identificacion_paciente }}) · Emitido {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}
                </td>
                <td style="text-align:right; width:20%;">
                    <span class="page-number"></span>
                </td>
            </tr>
        </table>
    </div>

    <table class="doc-header">
        <tr>
            <td style="width: 48%;">
                @if (!empty($logoPath))
                    <img src="{{ $logoPath }}" alt="Centro Médico Coralis" class="clinic-logo">
                @else
                    <p class="clinic-name">Centro Médico Coralis</p>
                @endif
            </td>
            <td style="width: 52%;">
                <p class="doc-title">Historial Clínico Completo</p>
                <p class="doc-meta">
                    Fecha de emisión: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}<br>
                    Total de consultas registradas: <strong>{{ $consultas->count() }}</strong>
                </p>
            </td>
        </tr>
    </table>

    <div class="section-box keep-together">
        <div class="section-title">Datos del Paciente</div>
        <table class="info-table">
            <tr>
                <td style="width: 40%;">
                    <span class="field-label">Nombre Completo</span>
                    <span class="field-value"><strong>{{ $paciente->nombre_paciente }} {{ $paciente->apellido_paciente }}</strong></span>
                </td>
                <td style="width: 22%;">
                    <span class="field-label">Cédula / Identificación</span>
                    <span class="field-value">{{ $val($paciente->identificacion_paciente) }}</span>
                </td>
                <td style="width: 15%;">
                    <span class="field-label">Sexo</span>
                    <span class="field-value">{{ $paciente->sexo_paciente === 'm' ? 'Masculino' : ($paciente->sexo_paciente === 'f' ? 'Femenino' : '—') }}</span>
                </td>
                <td style="width: 23%;">
                    <span class="field-label">Fecha Nac. / Edad</span>
                    <span class="field-value">{{ $fechaNacTexto }} ({{ $edadTexto }})</span>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="field-label">Correo Electrónico</span>
                    <span class="field-value">{{ $val($paciente->email_paciente) }}</span>
                </td>
                <td>
                    <span class="field-label">Teléfono</span>
                    <span class="field-value">{{ $val($paciente->telefono_paciente) }}</span>
                </td>
                <td>
                    <span class="field-label">Estado Civil</span>
                    <span class="field-value">{{ $val($paciente->estado_civil_paciente) }}</span>
                </td>
                <td>
                    <span class="field-label">Lugar de Trabajo</span>
                    <span class="field-value">{{ $val($paciente->lugar_trabajo) }}</span>
                </td>
            </tr>
            @if (trim((string) $paciente->direccion_paciente) !== '' || trim((string) $paciente->comentario_paciente) !== '')
                <tr>
                    <td colspan="2">
                        <span class="field-label">Dirección</span>
                        <span class="field-value">{{ $val($paciente->direccion_paciente) }}</span>
                    </td>
                    <td colspan="2">
                        <span class="field-label">Observaciones</span>
                        <span class="field-value">{!! trim((string) $paciente->comentario_paciente) !== '' ? nl2br(e(strip_tags($paciente->comentario_paciente))) : '—' !!}</span>
                    </td>
                </tr>
            @endif
            @if (trim((string) $paciente->alergias) !== '' || trim((string) $paciente->medicinas) !== '')
                <tr class="alert-row">
                    <td colspan="2">
                        <span class="field-label alert-label">Alergias (Ficha)</span>
                        <span class="field-value">{{ $val($paciente->alergias) }}</span>
                    </td>
                    <td colspan="2">
                        <span class="field-label alert-label">Medicamentos / APP (Ficha)</span>
                        <span class="field-value">{{ $val($paciente->medicinas) }}</span>
                    </td>
                </tr>
            @endif
        </table>
    </div>

    <div class="consultas-heading">Registro de Consultas ({{ $consultas->count() }})</div>

    @if ($consultas->isEmpty())
        <div class="empty-state">
            El paciente no registra consultas finalizadas (en estado TERMINADA o CERRADA).
        </div>
    @else
        @foreach ($consultas as $index => $consulta)
            @php
                $fechaConsulta = $consulta->fecha_consulta
                    ? \Carbon\Carbon::parse($consulta->fecha_consulta)->format('d/m/Y')
                    : ($consulta->created_at ? \Carbon\Carbon::parse($consulta->created_at)->format('d/m/Y') : '—');
                $nombreDoctor = $consulta->doctor
                    ? trim($consulta->doctor->primer_nombre_usuario . ' ' . $consulta->doctor->apellido_usuario)
                    : 'No registrado';
                $certificado = $certificados[$consulta->id] ?? null;
                $constancia = $constancias[$consulta->id] ?? null;
                $ordenLab = $ordenes[$consulta->id] ?? null;
                $referenciaDatos = null;
                if ($consulta->referencia && !empty($consulta->referencia->datos)) {
                    $referenciaDatos = is_array($consulta->referencia->datos)
                        ? $consulta->referencia->datos
                        : json_decode($consulta->referencia->datos, true);
                }
            @endphp

            <div class="consulta-card">
                <div class="keep-together">
                    <table class="consulta-header">
                        <tr>
                            <td style="width: 24%;">
                                <span class="consulta-num">Consulta #{{ $consultas->count() - $index }}</span>
                                <span style="font-size: 7.8px; opacity: 0.9;">(ID {{ $consulta->id }})</span>
                            </td>
                            <td style="width: 24%;">
                                <strong>Fecha:</strong> {{ $fechaConsulta }}
                            </td>
                            <td style="width: 38%;">
                                <strong>Doctor:</strong> {{ $nombreDoctor }}
                            </td>
                            <td style="width: 14%; text-align: right;">
                                <span class="badge-estado">{{ $consulta->estado_consulta }}</span>
                            </td>
                        </tr>
                    </table>

                    <table class="vitals-table">
                        <tr>
                            <th style="width:14%;">Frec. Resp.</th>
                            <th style="width:14%;">Frec. Card.</th>
                            <th style="width:15%;">Presión Art.</th>
                            <th style="width:13%;">Temperatura</th>
                            <th style="width:14%;">Sat. O₂</th>
                            <th style="width:15%;">Peso</th>
                            <th style="width:15%;">Talla</th>
                        </tr>
                        <tr>
                            <td>{{ $val($consulta->frecuencia_respiratoria) }}</td>
                            <td>{{ $val($consulta->frecuencia_cardiaca) }}</td>
                            <td>{{ $val($consulta->presion_arterial) }}</td>
                            <td>{{ $val($consulta->temperatura) }}</td>
                            <td>{{ $val($consulta->saturacion_oxigeno) }}</td>
                            <td>{{ $val($consulta->peso) }}</td>
                            <td>{{ $val($consulta->talla) }}</td>
                        </tr>
                    </table>
                </div>

                <table class="detail-table">
                    <tr>
                        <td style="width: {{ trim((string) $consulta->responsable_menor) !== '' ? '50%' : '100%' }};" @if (trim((string) $consulta->responsable_menor) === '') colspan="2" @endif>
                            <span class="field-label">Motivo de Consulta</span>
                            <span class="field-value">{{ $val($consulta->motivo_consulta) }}</span>
                        </td>
                        @if (trim((string) $consulta->responsable_menor) !== '')
                            <td style="width: 50%;">
                                <span class="field-label">Responsable (Menor) / Parentesco</span>
                                <span class="field-value">
                                    {{ $consulta->responsable_menor }}
                                    @if (trim((string) $consulta->parentesco_menor) !== '')
                                        ({{ $consulta->parentesco_menor }})
                                    @endif
                                </span>
                            </td>
                        @endif
                    </tr>

                    @if (trim((string) $consulta->alergias) !== '' || trim((string) $consulta->medicinas) !== '')
                        <tr class="alert-row">
                            <td style="width: 50%;">
                                <span class="field-label alert-label">Alergias</span>
                                <span class="field-value">{!! trim((string) $consulta->alergias) !== '' ? nl2br(e($consulta->alergias)) : '—' !!}</span>
                            </td>
                            <td style="width: 50%;">
                                <span class="field-label alert-label">Antecedentes Personales (APP)</span>
                                <span class="field-value">{!! trim((string) $consulta->medicinas) !== '' ? nl2br(e($consulta->medicinas)) : '—' !!}</span>
                            </td>
                        </tr>
                    @endif

                    <tr>
                        <td colspan="2">
                            <span class="field-label">Historia Clínica</span>
                            <span class="field-value">{!! trim((string) $consulta->historia_clinica) !== '' ? nl2br(e($consulta->historia_clinica)) : '<span class="muted">Sin registro</span>' !!}</span>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2">
                            <span class="field-label">Examen Físico</span>
                            <span class="field-value">{!! trim((string) $consulta->examen_fisico) !== '' ? nl2br(e($consulta->examen_fisico)) : '<span class="muted">Sin registro</span>' !!}</span>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2">
                            <span class="field-label">Laboratorios / Exámenes</span>
                            <span class="field-value">{!! trim((string) $consulta->laboratorios_examenes) !== '' ? nl2br(e($consulta->laboratorios_examenes)) : '<span class="muted">Sin registro</span>' !!}</span>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2">
                            <span class="field-label">Diagnóstico</span>
                            <span class="field-value"><strong>{{ $val($consulta->diagnostico) }}</strong></span>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2">
                            <span class="field-label">Tratamientos / Recomendaciones</span>
                            <span class="field-value">{!! trim((string) $consulta->recomendaciones) !== '' ? nl2br(e($consulta->recomendaciones)) : '<span class="muted">Sin registro</span>' !!}</span>
                        </td>
                    </tr>

                    @if ($consulta->recetas->isNotEmpty())
                        <tr>
                            <td colspan="2">
                                <span class="field-label">Receta Médica</span>
                                <table class="sub-table">
                                    <thead>
                                        <tr>
                                            <th style="width:14%;">Tipo</th>
                                            <th style="width:26%;">Medicamento</th>
                                            <th style="width:16%;">Dosis</th>
                                            <th style="width:16%;">Cantidad</th>
                                            <th style="width:28%;">Tratamiento</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($consulta->recetas as $receta)
                                            <tr>
                                                <td>{{ $val($receta->tipo) }}</td>
                                                <td>{{ $val($receta->medicamento) }}</td>
                                                <td>{{ $val($receta->dosis) }}</td>
                                                <td>{{ $val($receta->cantidad) }}</td>
                                                <td>{{ $val($receta->tratamiento) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    @endif

                    @if ($consulta->estudios->isNotEmpty())
                        <tr>
                            <td colspan="2">
                                <span class="field-label">Órdenes de Estudios</span>
                                <table class="sub-table">
                                    <thead>
                                        <tr>
                                            <th style="width:22%;">Tipo</th>
                                            <th style="width:36%;">Estudio</th>
                                            <th style="width:42%;">Informe Clínico</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($consulta->estudios as $estudio)
                                            <tr>
                                                <td>{{ $val($estudio->tipo) }}</td>
                                                <td>{{ $val($estudio->estudio) }}</td>
                                                <td>{{ $val($estudio->informe_clinico) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    @endif

                    @if (is_array($referenciaDatos) && count($referenciaDatos) > 0)
                        <tr>
                            <td colspan="2">
                                <span class="field-label">Referencia Médica</span>
                                <table class="sub-table">
                                    <tbody>
                                        @if (!empty($referenciaDatos['RefiereA']))
                                            <tr>
                                                <th style="width:24%;">Referido a</th>
                                                <td>{{ $referenciaDatos['RefiereA'] }}</td>
                                            </tr>
                                        @endif
                                        @if (!empty($referenciaDatos['txtAmammensia']))
                                            <tr>
                                                <th>Anamnesis</th>
                                                <td>{!! nl2br(e($referenciaDatos['txtAmammensia'])) !!}</td>
                                            </tr>
                                        @endif
                                        @if (!empty($referenciaDatos['txtExamenFisico']))
                                            <tr>
                                                <th>Examen Físico (Ref.)</th>
                                                <td>{!! nl2br(e($referenciaDatos['txtExamenFisico'])) !!}</td>
                                            </tr>
                                        @endif
                                        @if (!empty($referenciaDatos['txtDiagnostico']))
                                            <tr>
                                                <th>Diagnóstico (Ref.)</th>
                                                <td>{!! nl2br(e($referenciaDatos['txtDiagnostico'])) !!}</td>
                                            </tr>
                                        @endif
                                        @if (!empty($referenciaDatos['txtTratamiento']))
                                            <tr>
                                                <th>Tratamiento (Ref.)</th>
                                                <td>{!! nl2br(e($referenciaDatos['txtTratamiento'])) !!}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    @endif

                    @if ($certificado || $constancia || $ordenLab)
                        <tr>
                            <td colspan="2">
                                <span class="field-label">Otros Documentos Emitidos</span>
                                @if ($certificado)
                                    <span class="doc-tag">
                                        Certificado #{{ $certificado->numero }}
                                        @if (!empty($certificado->fecha_certificado))
                                            ({{ \Carbon\Carbon::parse($certificado->fecha_certificado)->format('d/m/Y') }})
                                        @endif
                                    </span>
                                @endif
                                @if ($constancia)
                                    <span class="doc-tag">
                                        Constancia
                                        @if (!empty($constancia->fecha))
                                            {{ \Carbon\Carbon::parse($constancia->fecha)->format('d/m/Y') }}
                                        @endif
                                        @if (!empty($constancia->hora_inicio) && !empty($constancia->hora_fin))
                                            ({{ $constancia->hora_inicio }} - {{ $constancia->hora_fin }})
                                        @endif
                                    </span>
                                @endif
                                @if ($ordenLab)
                                    <span class="doc-tag">Orden de Laboratorio #{{ $ordenLab->id }}</span>
                                @endif
                            </td>
                        </tr>
                    @endif
                </table>
            </div>
        @endforeach
    @endif

</body>
</html>
