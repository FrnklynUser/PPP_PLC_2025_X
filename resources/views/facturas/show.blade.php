@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Detalles de Factura #{{ $factura->numero_factura }}</h1>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white shadow-lg rounded-lg p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <p class="text-gray-700"><strong class="font-semibold">Fecha:</strong> {{ $factura->fecha_factura->format('d/m/Y') }}</p>
                <p class="text-gray-700"><strong class="font-semibold">Tipo:</strong>
                    @if ($factura->cliente_id)
                        Venta
                    @elseif ($factura->proveedor_id)
                        Compra
                    @endif
                </p>
                @if ($factura->cliente)
                    <p class="text-gray-700"><strong class="font-semibold">Cliente:</strong> {{ $factura->cliente->nombre }} ({{ $factura->cliente->ruc }})</p>
                @endif
                @if ($factura->proveedor)
                    <p class="text-gray-700"><strong class="font-semibold">Proveedor:</strong> {{ $factura->proveedor->nombre }} ({{ $factura->proveedor->ruc }})</p>
                @endif
            </div>
            <div class="text-right">
                <p class="text-gray-700"><strong class="font-semibold">Estado:</strong>
                    @if ($factura->estado == \App\Models\Factura::ESTADO_PENDIENTE)
                        <span class="bg-yellow-200 text-yellow-800 py-1 px-3 rounded-full text-sm">Pendiente</span>
                    @elseif ($factura->estado == \App\Models\Factura::ESTADO_PAGADA)
                        <span class="bg-green-200 text-green-800 py-1 px-3 rounded-full text-sm">Pagada</span>
                    @elseif ($factura->estado == \App\Models\Factura::ESTADO_ANULADA)
                        <span class="bg-red-200 text-red-800 py-1 px-3 rounded-full text-sm">Anulada</span>
                    @endif
                </p>
                <p class="text-gray-700"><strong class="font-semibold">Sub Total:</strong> S/ {{ number_format($factura->sub_total, 2) }}</p>
                <p class="text-gray-700"><strong class="font-semibold">IGV (18%):</strong> S/ {{ number_format($factura->igv, 2) }}</p>
                <p class="text-xl text-gray-900"><strong class="font-semibold">Total:</strong> S/ {{ number_format($factura->total, 2) }}</p>
            </div>
        </div>

        <h2 class="text-2xl font-bold mb-4 text-gray-800">Materiales</h2>
        <div class="overflow-x-auto mb-6">
            <table class="min-w-full bg-white border border-gray-200">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                        <th class="py-3 px-6 text-left">Material</th>
                        <th class="py-3 px-6 text-center">Cantidad</th>
                        <th class="py-3 px-6 text-right">Precio Unitario</th>
                        <th class="py-3 px-6 text-right">Total Línea</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-sm font-light">
                    @foreach ($factura->detalles as $detalle)
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="py-3 px-6 text-left">{{ $detalle->material->nombre }}</td>
                        <td class="py-3 px-6 text-center">{{ $detalle->cantidad }}</td>
                        <td class="py-3 px-6 text-right">S/ {{ number_format($detalle->precio_unitario, 2) }}</td>
                        <td class="py-3 px-6 text-right">S/ {{ number_format($detalle->total_linea, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($factura->bonificaciones->count() > 0)
            <h2 class="text-2xl font-bold mb-4 text-gray-800">Bonificaciones</h2>
            <div class="overflow-x-auto mb-6">
                <table class="min-w-full bg-white border border-gray-200">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                            <th class="py-3 px-6 text-left">Observación</th>
                            <th class="py-3 px-6 text-center">Cantidad</th>
                            <th class="py-3 px-6 text-center">Porcentaje Descuento</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 text-sm font-light">
                        @foreach ($factura->bonificaciones as $bonificacion)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="py-3 px-6 text-left">{{ $bonificacion->observacion }}</td>
                            <td class="py-3 px-6 text-center">{{ $bonificacion->cantidad ?? 'N/A' }}</td>
                            <td class="py-3 px-6 text-center">{{ $bonificacion->porcentaje_descuento ? $bonificacion->porcentaje_descuento . '%' : 'N/A' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @livewire('facturas.adjuntos-factura', ['factura' => $factura])

        <div class="flex justify-between items-center mt-6">
            <a href="{{ route('facturas.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Volver al Listado
            </a>
            <a href="{{ route('facturas.pdf', $factura->id) }}" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" target="_blank">
                Generar PDF
            </a>
            @if ($factura->estado == \App\Models\Factura::ESTADO_PENDIENTE)
                <form action="{{ route('facturas.update', $factura->id) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Estás seguro de marcar esta factura como pagada?');">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="estado" value="{{ \App\Models\Factura::ESTADO_PAGADA }}">
                    <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Marcar como Pagada
                    </button>
                </form>
                @if ($factura->attachments->isEmpty())
                    <form action="{{ route('facturas.destroy', $factura->id) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Estás seguro de anular esta factura? Esta acción no se puede deshacer.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 hover:bg-red-800 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            Anular Factura
                        </button>
                    </form>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
