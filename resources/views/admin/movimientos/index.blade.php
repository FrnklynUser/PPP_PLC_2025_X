@extends('layouts.admin')

@section('title', 'Historial de Movimientos')

@section('content')
<div class="container mx-auto px-6 py-8 space-y-8">
    <!-- Header -->
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Historial de Movimientos de Inventario</h1>
            <p class="text-gray-600">Monitorea entradas, salidas y ajustes con filtros avanzados.</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
            <p class="text-blue-100 text-sm font-medium mb-1">Movimientos Totales</p>
            <p class="text-3xl font-bold">{{ \App\Models\MovimientoInventario::count() }}</p>
        </div>
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
            <p class="text-green-100 text-sm font-medium mb-1">Entradas del Mes</p>
            <p class="text-3xl font-bold">{{ \App\Models\MovimientoInventario::where('tipo_movimiento', 'entrada')->whereMonth('fecha_movimiento', now()->month)->count() }}</p>
        </div>
        <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg p-6 text-white">
            <p class="text-red-100 text-sm font-medium mb-1">Salidas del Mes</p>
            <p class="text-3xl font-bold">{{ \App\Models\MovimientoInventario::where('tipo_movimiento', 'salida')->whereMonth('fecha_movimiento', now()->month)->count() }}</p>
        </div>
        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl shadow-lg p-6 text-white">
            <p class="text-yellow-100 text-sm font-medium mb-1">Ajustes Pendientes</p>
            <p class="text-3xl font-bold">{{ \App\Models\MovimientoInventario::where('tipo_movimiento', 'ajuste')->where('status', 'pendiente')->count() }}</p>
        </div>
    </div>

    <!-- Tabla -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        @livewire('admin.movimientos-table')
    </div>
</div>
@endsection
