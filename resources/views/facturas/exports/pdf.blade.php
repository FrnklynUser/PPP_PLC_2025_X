<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Reporte de Facturas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 10px;
        }
        .company-info {
            margin-bottom: 20px;
        }
        .company-name {
            font-size: 18px;
            font-weight: bold;
            color: #4f46e5;
        }
        .report-title {
            font-size: 16px;
            font-weight: bold;
            margin: 10px 0;
        }
        .filters {
            margin-bottom: 15px;
            padding: 10px;
            background-color: #f5f5f5;
            border-radius: 4px;
        }
        .filters p {
            margin: 3px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #4f46e5;
            color: white;
            text-align: left;
            padding: 8px;
            font-weight: bold;
        }
        td {
            border: 1px solid #ddd;
            padding: 6px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .status-pendiente {
            background-color: #fef3c7;
            color: #92400e;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 11px;
        }
        .status-pagada {
            background-color: #dcfce7;
            color: #166534;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 11px;
        }
        .status-anulada {
            background-color: #fee2e2;
            color: #991b1b;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 11px;
        }
        .summary {
            margin-top: 20px;
            padding: 10px;
            background-color: #f8fafc;
            border-radius: 4px;
            border-left: 4px solid #4f46e5;
        }
        .summary p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-info">
            <div class="company-name">{{ config('app.name') }}</div>
            <div>RUC: {{ config('app.ruc') }}</div>
            <div>Dirección: {{ config('app.address') }}</div>
        </div>
        <div class="report-title">REPORTE DE FACTURAS</div>
        <div>Generado el: {{ now()->format('d/m/Y H:i:s') }}</div>
    </div>

    @if(isset($filtros) && (isset($filtros['start_date']) || isset($filtros['end_date']) || isset($filtros['tipo']) || isset($filtros['estado'])))
    <div class="filters">
        <h3>Filtros aplicados:</h3>
        @if(isset($filtros['start_date']) && $filtros['start_date'])
            <p><strong>Desde:</strong> {{ \Carbon\Carbon::parse($filtros['start_date'])->format('d/m/Y') }}</p>
        @endif
        @if(isset($filtros['end_date']) && $filtros['end_date'])
            <p><strong>Hasta:</strong> {{ \Carbon\Carbon::parse($filtros['end_date'])->format('d/m/Y') }}</p>
        @endif
        @if(isset($filtros['tipo']) && $filtros['tipo'])
            <p><strong>Tipo:</strong> {{ ucfirst($filtros['tipo']) }}</p>
        @endif
        @if(isset($filtros['estado']) && $filtros['estado'])
            <p><strong>Estado:</strong> {{ ucfirst($filtros['estado']) }}</p>
        @endif
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>N° Factura</th>
                <th>Fecha</th>
                <th>Tipo</th>
                <th>Cliente/Proveedor</th>
                <th class="text-right">Subtotal (S/)</th>
                <th class="text-right">IGV (S/)</th>
                <th class="text-right">Total (S/)</th>
                <th class="text-center">Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($facturas as $factura)
                <tr>
                    <td>{{ $factura->numero_factura }}</td>
                    <td>{{ $factura->fecha_factura->format('d/m/Y') }}</td>
                    <td>{{ $factura->tipo_factura }}</td>
                    <td>{{ $factura->cliente ? $factura->cliente->nombre : ($factura->proveedor ? $factura->proveedor->nombre : 'N/A') }}</td>
                    <td class="text-right">{{ number_format($factura->sub_total, 2) }}</td>
                    <td class="text-right">{{ number_format($factura->igv, 2) }}</td>
                    <td class="text-right">{{ number_format($factura->total, 2) }}</td>
                    <td class="text-center">
                        @if($factura->estado == 'pendiente')
                            <span class="status-pendiente">Pendiente</span>
                        @elseif($factura->estado == 'pagada')
                            <span class="status-pagada">Pagada</span>
                        @elseif($factura->estado == 'anulada')
                            <span class="status-anulada">Anulada</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No se encontraron facturas con los filtros seleccionados</td>
                </tr>
            @endforelse
        </tbody>
        @if($facturas->count() > 0)
        <tfoot>
            <tr>
                <th colspan="4" class="text-right">TOTALES:</th>
                <th class="text-right">S/ {{ number_format($facturas->sum('sub_total'), 2) }}</th>
                <th class="text-right">S/ {{ number_format($facturas->sum('igv'), 2) }}</th>
                <th class="text-right">S/ {{ number_format($facturas->sum('total'), 2) }}</th>
                <th></th>
            </tr>
        </tfoot>
        @endif
    </table>

    @if($facturas->count() > 0)
    <div class="summary">
        <p><strong>Resumen:</strong></p>
        <p>- Total de facturas: {{ $facturas->count() }}</p>
        <p>- Facturas pendientes: {{ $facturas->where('estado', 'pendiente')->count() }}</p>
        <p>- Facturas pagadas: {{ $facturas->where('estado', 'pagada')->count() }}</p>
        <p>- Facturas anuladas: {{ $facturas->where('estado', 'anulada')->count() }}</p>
    </div>
    @endif

    <div class="footer">
        <p>Este reporte fue generado automáticamente por el sistema el {{ now()->format('d/m/Y H:i:s') }}</p>
        <p>&copy; {{ date('Y') }} {{ config('app.name') }} - Todos los derechos reservados</p>
    </div>
</body>
</html>
