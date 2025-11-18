<!DOCTYPE html>
<html>
<head>
    <title>Factura #{{ $factura->numero_factura }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .invoice-details, .client-provider-details {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .invoice-details td, .client-provider-details td {
            padding: 5px;
            vertical-align: top;
        }
        .invoice-details .label, .client-provider-details .label {
            font-weight: bold;
            width: 120px;
            color: #555;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 10px;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
            color: #333;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .items-table th, .items-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .items-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            color: #333;
        }
        .totals-table {
            width: 30%;
            float: right;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .totals-table td {
            padding: 5px;
            border: 1px solid #ddd;
        }
        .totals-table .label {
            font-weight: bold;
            text-align: right;
            width: 50%;
            color: #555;
        }
        .totals-table .amount {
            text-align: right;
            font-weight: bold;
            color: #333;
        }
        .footer {
            text-align: center;
            margin-top: 50px;
            font-size: 10px;
            color: #888;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>FACTURA</h1>
            <p>Número: {{ $factura->numero_factura }}</p>
            <p>Fecha: {{ $factura->fecha_factura->format('d/m/Y') }}</p>
        </div>

        <table class="client-provider-details">
            <tr>
                <td class="label">
                    @if ($factura->cliente) Cliente: @elseif ($factura->proveedor) Proveedor: @endif
                </td>
                <td>
                    @if ($factura->cliente)
                        {{ $factura->cliente->nombre }} (RUC: {{ $factura->cliente->ruc }})
                    @elseif ($factura->proveedor)
                        {{ $factura->proveedor->nombre }} (RUC: {{ $factura->proveedor->ruc }})
                    @endif
                </td>
            </tr>
            <tr>
                <td class="label">Dirección:</td>
                <td>
                    @if ($factura->cliente)
                        {{ $factura->cliente->direccion }}
                    @elseif ($factura->proveedor)
                        {{ $factura->proveedor->direccion }}
                    @endif
                </td>
            </tr>
            <tr>
                <td class="label">Teléfono:</td>
                <td>
                    @if ($factura->cliente)
                        {{ $factura->cliente->telefono }}
                    @elseif ($factura->proveedor)
                        {{ $factura->proveedor->telefono }}
                    @endif
                </td>
            </tr>
        </table>

        <div class="section-title">Detalles de Materiales</div>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Material</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Total Línea</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($factura->detalles as $detalle)
                <tr>
                    <td>{{ $detalle->material->nombre }}</td>
                    <td>{{ $detalle->cantidad }}</td>
                    <td>S/ {{ number_format($detalle->precio_unitario, 2) }}</td>
                    <td>S/ {{ number_format($detalle->total_linea, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <table class="totals-table">
            <tr>
                <td class="label">Sub Total:</td>
                <td class="amount">S/ {{ number_format($factura->sub_total, 2) }}</td>
            </tr>
            <tr>
                <td class="label">IGV (18%):</td>
                <td class="amount">S/ {{ number_format($factura->igv, 2) }}</td>
            </tr>
            <tr>
                <td class="label">Total:</td>
                <td class="amount">S/ {{ number_format($factura->total, 2) }}</td>
            </tr>
        </table>

        <div style="clear: both;"></div>

        @if ($factura->bonificaciones->count() > 0)
            <div class="section-title">Bonificaciones</div>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Observación</th>
                        <th>Cantidad</th>
                        <th>Porcentaje Descuento</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($factura->bonificaciones as $bonificacion)
                    <tr>
                        <td>{{ $bonificacion->observacion }}</td>
                        <td>{{ $bonificacion->cantidad ?? 'N/A' }}</td>
                        <td>{{ $bonificacion->porcentaje_descuento ? $bonificacion->porcentaje_descuento . '%' : 'N/A' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <div class="footer">
            <p>Gracias por su preferencia.</p>
            <p>Estado de la factura:
                @if ($factura->estado == \App\Models\Factura::ESTADO_PENDIENTE)
                    PENDIENTE
                @elseif ($factura->estado == \App\Models\Factura::ESTADO_PAGADA)
                    PAGADA
                @elseif ($factura->estado == \App\Models\Factura::ESTADO_ANULADA)
                    ANULADA
                @endif
            </p>
        </div>
    </div>
</body>
</html>
