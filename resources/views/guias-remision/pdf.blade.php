<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Manifiesto de Carga - {{ $guiaRemision->numero_guia }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .header h1 {
            font-size: 18px;
            margin: 0;
            color: #000;
        }
        
        .header p {
            margin: 5px 0;
            font-size: 10px;
        }
        
        .section {
            margin-bottom: 20px;
        }
        
        .section-title {
            font-weight: bold;
            font-size: 14px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        
        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        
        .grid-item {
            margin-bottom: 5px;
        }
        
        .grid-item strong {
            display: inline-block;
            width: 150px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        th, td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
        }
        
        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .signature-section {
            margin-top: 40px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        
        .signature-box {
            border-top: 1px solid #333;
            padding-top: 5px;
            text-align: center;
            margin-top: 60px;
        }
        
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>MANIFIESTO DE CARGA</h1>
        <p>Número de Guía: {{ $guiaRemision->numero_guia }}</p>
        <p>Fecha de Emisión: {{ $guiaRemision->fecha_emision->format('d/m/Y') }}</p>
    </div>
    
    <div class="section">
        <div class="section-title">Datos Generales</div>
        <div class="grid">
            <div class="grid-item">
                <strong>Motivo de Traslado:</strong> {{ $guiaRemision->motivo_traslado }}
            </div>
            <div class="grid-item">
                <strong>Fecha de Traslado:</strong> {{ $guiaRemision->fecha_traslado->format('d/m/Y') }}
            </div>
            <div class="grid-item">
                <strong>Punto de Partida:</strong> {{ $guiaRemision->punto_partida }}
            </div>
            <div class="grid-item">
                <strong>Punto de Llegada:</strong> {{ $guiaRemision->punto_llegada }}
            </div>
            <div class="grid-item">
                <strong>Factura Asociada:</strong> {{ $guiaRemision->factura->numero_factura ?? 'N/A' }}
            </div>
            <div class="grid-item">
                <strong>Estado:</strong> 
                @if($guiaRemision->estado == 1)
                    Pendiente
                @elseif($guiaRemision->estado == 2)
                    En Tránsito
                @elseif($guiaRemision->estado == 3)
                    Entregado
                @elseif($guiaRemision->estado == 4)
                    Cancelado
                @endif
            </div>
        </div>
    </div>
    
    <div class="section">
        <div class="section-title">Información de Transporte</div>
        <div class="grid">
            <div class="grid-item">
                <strong>Empresa de Transporte:</strong> {{ $guiaRemision->empresaTransporte->razon_social ?? 'N/A' }}
            </div>
            <div class="grid-item">
                <strong>RUC:</strong> {{ $guiaRemision->empresaTransporte->ruc ?? 'N/A' }}
            </div>
            <div class="grid-item">
                <strong>Chofer:</strong> {{ $guiaRemision->chofer->nombre ?? 'N/A' }}
            </div>
            <div class="grid-item">
                <strong>Licencia:</strong> {{ $guiaRemision->chofer->licencia ?? 'N/A' }}
            </div>
            <div class="grid-item">
                <strong>Camión:</strong> {{ $guiaRemision->camion->marca ?? 'N/A' }} - {{ $guiaRemision->camion->placa ?? 'N/A' }}
            </div>
            <div class="grid-item">
                <strong>Capacidad:</strong> {{ $guiaRemision->camion->capacidad ?? 'N/A' }} kg
            </div>
        </div>
    </div>
    
    <div class="section">
        <div class="section-title">Materiales a Transportar</div>
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Material</th>
                    <th>Descripción</th>
                    <th>Cantidad</th>
                    <th>Unidad</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($guiaRemision->factura->detalles as $detalle)
                    <tr>
                        <td>{{ $detalle->material->id }}</td>
                        <td>{{ $detalle->material->nombre }}</td>
                        <td>{{ $detalle->material->descripcion }}</td>
                        <td class="text-right">{{ number_format($detalle->cantidad, 2) }}</td>
                        <td>{{ $detalle->material->unidad_medida }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No hay materiales asociados a esta guía.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="signature-section">
        <div class="signature-box">
            <p>Representante de la Empresa</p>
            <p>(Firma y Sello)</p>
        </div>
        <div class="signature-box">
            <p>Chofer</p>
            <p>(Firma)</p>
        </div>
        <div class="signature-box">
            <p>Cliente/Proveedor</p>
            <p>(Firma y Sello)</p>
        </div>
    </div>
</body>
</html>