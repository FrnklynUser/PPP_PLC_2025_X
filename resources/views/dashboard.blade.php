<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @php
                        $stockTotal = \App\Models\Material::sum('stock_actual');
                        $entradasMes = \App\Models\MovimientoInventario::where('tipo_movimiento','entrada')
                            ->whereMonth('fecha_movimiento', now()->month)
                            ->whereYear('fecha_movimiento', now()->year)
                            ->sum('cantidad');
                        $salidasMes = \App\Models\MovimientoInventario::where('tipo_movimiento','salida')
                            ->whereMonth('fecha_movimiento', now()->month)
                            ->whereYear('fecha_movimiento', now()->year)
                            ->sum('cantidad');
                        $topMateriales = \App\Models\Material::orderByDesc('stock_actual')->limit(5)->get();
                        $facturacionMensual = \App\Models\Factura::ventas()
                            ->whereMonth('fecha_factura', now()->month)
                            ->whereYear('fecha_factura', now()->year)
                            ->sum('total');
                    @endphp

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <div class="p-4 bg-white rounded-lg shadow">
                            <div class="text-sm text-gray-500">Stock total (kg)</div>
                            <div class="text-2xl font-bold">{{ number_format($stockTotal, 2) }}</div>
                        </div>
                        <div class="p-4 bg-white rounded-lg shadow">
                            <div class="text-sm text-gray-500">Entradas del mes (kg)</div>
                            <div class="text-2xl font-bold text-green-700">{{ number_format($entradasMes, 2) }}</div>
                        </div>
                        <div class="p-4 bg-white rounded-lg shadow">
                            <div class="text-sm text-gray-500">Salidas del mes (kg)</div>
                            <div class="text-2xl font-bold text-red-700">{{ number_format($salidasMes, 2) }}</div>
                        </div>
                        <div class="p-4 bg-white rounded-lg shadow">
                            <div class="text-sm text-gray-500">Facturación mensual (S/)</div>
                            <div class="text-2xl font-bold">{{ number_format($facturacionMensual, 2) }}</div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow">
                        <div class="p-4 border-b">
                            <div class="text-lg font-semibold">Top materiales por stock</div>
                        </div>
                        <div class="p-4">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Material</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Stock actual (kg)</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($topMateriales as $mat)
                                        <tr>
                                            <td class="px-4 py-2">{{ $mat->nombre }}</td>
                                            <td class="px-4 py-2">{{ number_format($mat->stock_actual, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
