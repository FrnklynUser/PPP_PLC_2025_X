@extends('reportes.pdf.layout')

@section('title', 'Reporte de Clientes Activos')

@section('content')
    <table>
        <thead>
            <tr>
                <th>Cliente</th>
                <th>RUC</th>
                <th class="text-right">Facturas</th>
                <th class="text-right">Total Facturado</th>
                <th class="text-right">Promedio x Factura</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalFacturas = 0;
                $totalMonto = 0;
            @endphp
            
            @forelse($data as $cliente)
                @php
                    $totalFacturas += $cliente->numero_facturas;
                    $totalMonto += $cliente->total_facturado;
                @endphp
                <tr>
                    <td>{{ $cliente->nombre }}</td>
                    <td>{{ $cliente->ruc }}</td>
                    <td class="text-right">{{ number_format($cliente->numero_facturas, 0) }}</td>
                    <td class="text-right">S/ {{ number_format($cliente->total_facturado, 2) }}</td>
                    <td class="text-right">S/ {{ number_format($cliente->total_facturado / max(1, $cliente->numero_facturas), 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No hay datos disponibles para los filtros seleccionados</td>
                </tr>
            @endforelse
        </tbody>
        @if($data->isNotEmpty())
        <tfoot>
            <tr style="font-weight: bold; background-color: #f7fafc;">
                <td colspan="2">Total General</td>
                <td class="text-right">{{ number_format($totalFacturas, 0) }}</td>
                <td class="text-right">S/ {{ number_format($totalMonto, 2) }}</td>
                <td class="text-right">S/ {{ number_format($totalMonto / max(1, $totalFacturas), 2) }}</td>
            </tr>
        </tfoot>
        @endif
    </table>
@endsection