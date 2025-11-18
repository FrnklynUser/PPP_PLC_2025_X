<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manifiesto de Carga - {{ $guia->numero_guia }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; color: #333; }
        .container { width: 100%; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; }
        .header h2 { margin: 5px 0; font-size: 18px; color: #555; }
        .details-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .details-table th, .details-table td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        .details-table th { background-color: #f2f2f2; font-weight: bold; }
        .section-title { font-size: 16px; font-weight: bold; margin-top: 20px; margin-bottom: 10px; border-bottom: 2px solid #333; padding-bottom: 5px; }
        .materials-table { width: 100%; border-collapse: collapse; }
        .materials-table th, .materials-table td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        .materials-table thead { background-color: #f2f2f2; }
        .materials-table th { font-weight: bold; }
        .footer { margin-top: 40px; padding-top: 20px; border-top: 1px solid #ccc; text-align: center; font-size: 10px; color: #777; }
        .signature-section { margin-top: 80px; width: 100%; }
        .signature-box { float: left; width: 45%; text-align: center; }
        .signature-line { border-top: 1px solid #333; margin-top: 60px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Manifiesto de Carga</h1>
            <h2>Guía de Remisión: {{ $guia->numero_guia }}</h2>
        </div>

        <div class="section-title">Información del Traslado</div>
        <table class="details-table">
            <tr>
                <th>Motivo del Traslado</th>
                <td>{{ $guia->motivo_traslado }}</td>
                <th>Factura Asociada</th>
                <td>{{ $guia->factura->numero_factura ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Fecha de Emisión</th>
                <td>{{ \Carbon\Carbon::parse($guia->fecha_emision)->format('d/m/Y') }}</td>
                <th>Fecha de Traslado</th>
                <td>{{ \Carbon\Carbon::parse($guia->fecha_traslado)->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <th>Punto de Partida</th>
                <td colspan="3">{{ $guia->punto_partida }}</td>
            </tr>
            <tr>
                <th>Punto de Llegada</th>
                <td colspan="3">{{ $guia->punto_llegada }}</td>
            </tr>
        </table>

        <div class="section-title">Información del Transporte</div>
        <table class="details-table">
            <tr>
                <th>Empresa de Transporte</th>
                <td>{{ $guia->empresaTransporte->razon_social }} (RUC: {{ $guia->empresaTransporte->ruc }})</td>
            </tr>
            <tr>
                <th>Conductor</th>
                <td>{{ $guia->chofer->nombre }} (Licencia: {{ $guia->chofer->licencia }})</td>
            </tr>
            <tr>
                <th>Vehículo</th>
                <td>{{ $guia->camion->marca }} {{ $guia->camion->modelo }} (Placa: {{ $guia->camion->placa }})</td>
            </tr>
        </table>

        <div class="section-title">Listado de Materiales</div>
        <table class="materials-table">
            <thead>
                <tr>
                    <th>Ítem</th>
                    <th>Material</th>
                    <th>Descripción</th>
                    <th>Cantidad</th>
                    <th>Unidad</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($guia->factura->detalles as $index => $detalle)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $detalle->material->nombre }}</td>
                        <td>{{ $detalle->material->descripcion }}</td>
                        <td>{{ $detalle->cantidad }}</td>
                        <td>{{ $detalle->material->unidad_medida }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center;">No hay materiales en esta guía.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line"></div>
                <p>Firma del Despachador</p>
            </div>
            <div class="signature-box" style="float: right;">
                <div class="signature-line"></div>
                <p>Firma del Conductor</p>
            </div>
        </div>

        <div class="footer">
            <p>Documento generado el {{ now()->format('d/m/Y H:i:s') }}</p>
        </div>
    </div>
</body>
</html>
