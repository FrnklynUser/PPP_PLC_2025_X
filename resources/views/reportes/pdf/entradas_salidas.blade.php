@extends('reportes.pdf.layout')

@section('title', 'Reporte de Entradas vs Salidas')

@section('content')
    <div style="margin-bottom: 20px;">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th class="text-right">Entradas</th>
                    <th class="text-right">Salidas</th>
                    <th class="text-right">Diferencia</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalEntradas = 0;
                    $totalSalidas = 0;
                @endphp
                
                @forelse($data as $registro)
                    @php
                        $totalEntradas += $registro->total_entradas;
                        $totalSalidas += $registro->total_salidas;
                        $diferencia = $registro->total_entradas - $registro->total_salidas;
                    @endphp
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($registro->dia)->format('d/m/Y') }}</td>
                        <td class="text-right" style="color: #166534;">{{ number_format($registro->total_entradas, 2) }}</td>
                        <td class="text-right" style="color: #991b1b;">{{ number_format($registro->total_salidas, 2) }}</td>
                        <td class="text-right" style="font-weight: 500; color: {{ $diferencia >= 0 ? '#166534' : '#991b1b' }};">
                            {{ $diferencia >= 0 ? '+' : '' }}{{ number_format($diferencia, 2) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No hay datos disponibles para los filtros seleccionados</td>
                    </tr>
                @endforelse
            </tbody>
            @if($data->isNotEmpty())
            <tfoot>
                @php
                    $diferenciaTotal = $totalEntradas - $totalSalidas;
                @endphp
                <tr style="font-weight: bold; background-color: #f7fafc;">
                    <td>Total General</td>
                    <td class="text-right" style="color: #166534;">{{ number_format($totalEntradas, 2) }}</td>
                    <td class="text-right" style="color: #991b1b;">{{ number_format($totalSalidas, 2) }}</td>
                    <td class="text-right" style="color: {{ $diferenciaTotal >= 0 ? '#166534' : '#991b1b' }};">
                        {{ $diferenciaTotal >= 0 ? '+' : '' }}{{ number_format($diferenciaTotal, 2) }}
                    </td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

    @if($data->isNotEmpty())
    <div style="margin-top: 30px; page-break-before: always;">
        <h3 style="font-size: 14pt; font-weight: 600; margin-bottom: 10px; border-bottom: 1px solid #e2e8f0; padding-bottom: 5px;">
            Resumen de Totales
        </h3>
        <table>
            <tr>
                <td style="width: 50%; padding: 8px 12px; border: 1px solid #e2e8f0; font-weight: 600;">Total Entradas:</td>
                <td style="padding: 8px 12px; border: 1px solid #e2e8f0; text-align: right; color: #166534;">
                    {{ number_format($totalEntradas, 2) }}
                </td>
            </tr>
            <tr>
                <td style="padding: 8px 12px; border: 1px solid #e2e8f0; font-weight: 600;">Total Salidas:</td>
                <td style="padding: 8px 12px; border: 1px solid #e2e8f0; text-align: right; color: #991b1b;">
                    {{ number_format($totalSalidas, 2) }}
                </td>
            </tr>
            <tr>
                <td style="padding: 8px 12px; border: 1px solid #e2e8f0; font-weight: 600;">Diferencia Total:</td>
                <td style="padding: 8px 12px; border: 1px solid #e2e8f0; text-align: right; font-weight: 600; color: {{ $diferenciaTotal >= 0 ? '#166534' : '#991b1b' }};">
                    {{ $diferenciaTotal >= 0 ? '+' : '' }}{{ number_format($diferenciaTotal, 2) }}
                </td>
            </tr>
        </table>
    </div>
    @endif
@endsection