@extends('reportes.pdf.layout')

@section('title', 'Reporte de Movimientos de Inventario')

@section('content')
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Material</th>
                <th>Tipo</th>
                <th class="text-right">Cantidad</th>
                <th>Descripción</th>
                <th>Usuario</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $movimiento)
                <tr>
                    <td>{{ $movimiento->fecha_movimiento ? \Carbon\Carbon::parse($movimiento->fecha_movimiento)->format('d/m/Y H:i') : 'N/A' }}</td>
                    <td>{{ $movimiento->material->nombre ?? 'N/A' }}</td>
                    <td style="text-align: center;">
                        @if($movimiento->tipo_movimiento === 'entrada')
                            <span style="display: inline-block; padding: 2px 8px; border-radius: 9999px; font-weight: 600; font-size: 9pt; background-color: #dcfce7; color: #166534;">
                                Entrada
                            </span>
                        @else
                            <span style="display: inline-block; padding: 2px 8px; border-radius: 9999px; font-weight: 600; font-size: 9pt; background-color: #fee2e2; color: #991b1b;">
                                Salida
                            </span>
                        @endif
                    </td>
                    <td class="text-right">{{ number_format($movimiento->cantidad, 2) }}</td>
                    <td>{{ $movimiento->descripcion }}</td>
                    <td>{{ $movimiento->user->name ?? 'Sistema' }}</td>
                    <td>{{ $movimiento->estado ?? 'Completado' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No hay movimientos para los filtros seleccionados</td>
                </tr>
            @endforelse
        </tbody>
        @if($data->isNotEmpty())
        <tfoot>
            <tr style="font-weight: bold; background-color: #f7fafc;">
                <td colspan="3">Total de registros</td>
                <td class="text-right">{{ $data->count() }}</td>
                <td colspan="3"></td>
            </tr>
        </tfoot>
        @endif
    </table>
@endsection