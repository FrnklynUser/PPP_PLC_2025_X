@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-6 py-8 space-y-6">
        <!-- Header -->
        <div class="mb-2">
            <div class="flex items-start justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-1">Panel Analítico</h1>
                    <p class="text-gray-600">Monitorea inventario, movimientos y finanzas en tiempo real.</p>
                </div>
            </div>
        </div>
        
        <!-- Content Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-gray-900">Resumen General</h2>
                <div class="ml-4">
                    <a href="{{ route('reportes.generator') }}" 
                    class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-purple-700 text-white rounded-lg hover:from-purple-700 hover:to-purple-800 transition duration-200 shadow-lg whitespace-nowrap">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Abrir Generador
                    </a>
                </div>
            </div>

        @php
            $stockTotal = \App\Models\Material::sum('stock_actual');
            $entradasMes = \App\Models\MovimientoInventario::where('tipo_movimiento', 'entrada')
                ->whereMonth('fecha_movimiento', now()->month)
                ->whereYear('fecha_movimiento', now()->year)
                ->sum('cantidad');
            $salidasMes = \App\Models\MovimientoInventario::where('tipo_movimiento', 'salida')
                ->whereMonth('fecha_movimiento', now()->month)
                ->whereYear('fecha_movimiento', now()->year)
                ->sum('cantidad');
            $facturacionMensual = \App\Models\Factura::ventas()
                ->whereMonth('fecha_factura', now()->month)
                ->whereYear('fecha_factura', now()->year)
                ->sum('total');
            $topMateriales = \App\Models\Material::orderByDesc('stock_actual')->limit(5)->get();
            $movimientosRecientes = \App\Models\MovimientoInventario::with('material')
                ->orderByDesc('fecha_movimiento')
                ->limit(6)
                ->get();
            $balanceNeto = $entradasMes - $salidasMes;
        @endphp

        <!-- KPIs -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white h-full">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium mb-1">Stock total (kg)</p>
                        <p class="text-3xl font-bold">{{ number_format($stockTotal, 2) }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg p-3">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white h-full">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm font-medium mb-1">Entradas del mes (kg)</p>
                        <p class="text-3xl font-bold">{{ number_format($entradasMes, 2) }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg p-3">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m3 0h1a3 3 0 013 3v1a3 3 0 01-3 3h-1m-4 0H8a3 3 0 01-3-3v-1a3 3 0 013-3h1m4 0V8a3 3 0 013-3h1a3 3 0 013 3v1a3 3 0 01-3 3h-1"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg p-6 text-white h-full">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-red-100 text-sm font-medium mb-1">Salidas del mes (kg)</p>
                        <p class="text-3xl font-bold">{{ number_format($salidasMes, 2) }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg p-3">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white h-full">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm font-medium mb-1">Facturación mensual (S/)</p>
                        <p class="text-3xl font-bold">{{ number_format($facturacionMensual, 2) }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg p-3">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c1.657 0 3-.895 3-2s-1.343-2-3-2-3 .895-3 2 1.343 2 3 2zm0 0v12m-7-6h14"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
            <br>
        <!-- Detail Cards -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <!-- Top materiales -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">Top materiales por stock</h2>
                        <p class="text-sm text-gray-500">Los 5 materiales con mayor disponibilidad actual.</p>
                    </div>
                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-indigo-50 text-indigo-600">Inventario</span>
                </div>
                <div class="p-6 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Material</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Stock (kg)</th>
                        </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                        @foreach($topMateriales as $mat)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3 text-sm font-semibold text-gray-900">{{ $mat->nombre }}</td>
                                <td class="px-6 py-3 text-sm text-gray-600">{{ number_format($mat->stock_actual, 2) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Resumen ejecutivo -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">Indicadores clave del mes en curso</h2>
                    </div>
                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-50 text-green-600">Tiempo real</span>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Balance neto (kg)</p>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($balanceNeto, 2) }}</p>
                        </div>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $balanceNeto >= 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $balanceNeto >= 0 ? 'Positivo' : 'Negativo' }}
                        </span>
                    </div>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div class="p-4 rounded-lg bg-gray-50 border border-gray-100">
                            <p class="text-gray-500">Promedio diario de entradas</p>
                            <p class="text-xl font-semibold text-gray-900">{{ number_format($entradasMes / max(now()->day, 1), 2) }}</p>
                        </div>
                        <div class="p-4 rounded-lg bg-gray-50 border border-gray-100">
                            <p class="text-gray-500">Promedio diario de salidas</p>
                            <p class="text-xl font-semibold text-gray-900">{{ number_format($salidasMes / max(now()->day, 1), 2) }}</p>
                        </div>
                    </div>
                    <div class="p-4 rounded-lg bg-gray-50 border border-gray-100">
                        <p class="text-gray-500 mb-1">Facturación proyectada (30 días)</p>
                        <p class="text-xl font-semibold text-gray-900">S/ {{ number_format(($facturacionMensual / max(now()->day, 1)) * 30, 2) }}</p>
                    </div>
                </div>
            </div>

            <!-- Movimientos recientes -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">Últimos registros de entradas y salidas</h2>
                    </div>
                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-50 text-blue-600">6 registros</span>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse($movimientosRecientes as $movimiento)
                        <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50">
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $movimiento->material->nombre ?? 'Material eliminado' }}</p>
                                <p class="text-xs text-gray-500">{{ optional($movimiento->fecha_movimiento)->format('d/m/Y H:i') ?? $movimiento->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div class="text-right">
                                <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $movimiento->tipo_movimiento === 'entrada' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ ucfirst($movimiento->tipo_movimiento) }}
                                </span>
                                <p class="text-lg font-bold text-gray-900">{{ number_format($movimiento->cantidad, 2) }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-10 text-center text-gray-500">
                            No se registraron movimientos recientes.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
