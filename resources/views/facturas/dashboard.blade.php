@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Dashboard de Facturación</h1>
        <div class="flex space-x-4">
            <a href="{{ route('facturas.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center">
                <i class="fas fa-list mr-2"></i> Ver Todas las Facturas
            </a>
            <a href="{{ route('facturas.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center">
                <i class="fas fa-plus mr-2"></i> Nueva Factura
            </a>
        </div>
    </div>

    <!-- Filtros -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-700 mb-4">Filtros</h2>
        <form action="{{ route('facturas.dashboard') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Año</label>
                <select name="year" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    @for($i = date('Y') - 5; $i <= date('Y') + 1; $i++)
                        <option value="{{ $i }}" {{ $i == $currentYear ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mes</label>
                <select name="month" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    @foreach([
                        '1' => 'Enero', '2' => 'Febrero', '3' => 'Marzo', '4' => 'Abril',
                        '5' => 'Mayo', '6' => 'Junio', '7' => 'Julio', '8' => 'Agosto',
                        '9' => 'Septiembre', '10' => 'Octubre', '11' => 'Noviembre', '12' => 'Diciembre'
                    ] as $key => $month)
                        <option value="{{ $key }}" {{ $key == $currentMonth ? 'selected' : '' }}>{{ $month }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-filter mr-2"></i> Filtrar
                </button>
            </div>
        </form>
    </div>

    <!-- KPIs -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Facturas -->
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-indigo-500">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-indigo-100 text-indigo-600 mr-4">
                    <i class="fas fa-file-invoice text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Facturas</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($totalInvoices) }}</p>
                </div>
            </div>
        </div>

        <!-- Ventas del Mes -->
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                    <i class="fas fa-arrow-up text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Ventas {{ date('F Y') }}</p>
                    <p class="text-2xl font-bold text-gray-800">S/ {{ number_format($monthlySales, 2) }}</p>
                    @php
                        $prevMonthSales = \App\Models\Factura::whereYear('fecha_factura', now()->subMonth()->year)
                            ->whereMonth('fecha_factura', now()->subMonth()->month)
                            ->where('estado', '!=', \App\Models\Factura::ESTADO_ANULADA)
                            ->whereNotNull('cliente_id')
                            ->sum('total');
                        $salesDiff = $prevMonthSales != 0 ? (($monthlySales - $prevMonthSales) / $prevMonthSales) * 100 : 0;
                    @endphp
                    <p class="text-sm {{ $salesDiff >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        <i class="fas {{ $salesDiff >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }}"></i>
                        {{ number_format(abs($salesDiff), 1) }}% vs mes anterior
                    </p>
                </div>
            </div>
        </div>

        <!-- Compras del Mes -->
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                    <i class="fas fa-arrow-down text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Compras {{ date('F Y') }}</p>
                    <p class="text-2xl font-bold text-gray-800">S/ {{ number_format($monthlyPurchases, 2) }}</p>
                    @php
                        $prevMonthPurchases = \App\Models\Factura::whereYear('fecha_factura', now()->subMonth()->year)
                            ->whereMonth('fecha_factura', now()->subMonth()->month)
                            ->where('estado', '!=', \App\Models\Factura::ESTADO_ANULADA)
                            ->whereNotNull('proveedor_id')
                            ->sum('total');
                        $purchaseDiff = $prevMonthPurchases != 0 ? (($monthlyPurchases - $prevMonthPurchases) / $prevMonthPurchases) * 100 : 0;
                    @endphp
                    <p class="text-sm {{ $purchaseDiff <= 0 ? 'text-green-600' : 'text-red-600' }}">
                        <i class="fas {{ $purchaseDiff <= 0 ? 'fa-arrow-down' : 'fa-arrow-up' }}"></i>
                        {{ number_format(abs($purchaseDiff), 1) }}% vs mes anterior
                    </p>
                </div>
            </div>
        </div>

        <!-- Pendientes -->
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-yellow-500">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                    <i class="fas fa-clock text-xl"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Facturas Pendientes</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $pendingInvoices }}</p>
                    @php
                        $pendingAmount = \App\Models\Factura::where('estado', \App\Models\Factura::ESTADO_PENDIENTE)
                            ->sum('total');
                    @endphp
                    <p class="text-sm text-gray-600">S/ {{ number_format($pendingAmount, 2) }} por cobrar</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Gráfico de Ventas Anuales -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800">Ventas Anuales {{ $currentYear }}</h2>
                <span class="text-sm text-indigo-600">S/ {{ number_format($yearlySales, 2) }}</span>
            </div>
            <div class="h-64">
                <canvas id="yearlySalesChart"></canvas>
            </div>
        </div>

        <!-- Top Clientes -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800">Top Clientes {{ $currentYear }}</h2>
                <a href="{{ route('clientes.index') }}" class="text-sm text-indigo-600 hover:underline">Ver todos</a>
            </div>
            <div class="space-y-4">
                @forelse($topCustomers as $customer)
                    <div>
                        <div class="flex justify-between text-sm text-gray-600 mb-1">
                            <span>{{ $customer->cliente->nombre }}</span>
                            <span class="font-medium">S/ {{ number_format($customer->total, 2) }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            @php
                                $percentage = ($customer->total / ($topCustomers->first()->total ?: 1)) * 100;
                            @endphp
                            <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">No hay datos de clientes</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Últimas Facturas -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-800">Últimas Facturas</h2>
                <a href="{{ route('facturas.index') }}" class="text-sm text-indigo-600 hover:underline">Ver todas</a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">N° Factura</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cliente/Proveedor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($recentInvoices as $invoice)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $invoice->numero_factura }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $invoice->fecha_factura->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $invoice->cliente ? $invoice->cliente->nombre : ($invoice->proveedor ? $invoice->proveedor->nombre : 'N/A') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                S/ {{ number_format($invoice->total, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($invoice->estado == \App\Models\Factura::ESTADO_PAGADA)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        Pagada
                                    </span>
                                @elseif($invoice->estado == \App\Models\Factura::ESTADO_PENDIENTE)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        Pendiente
                                    </span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        Anulada
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('facturas.show', $invoice->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('facturas.pdf', $invoice->id) }}" target="_blank" class="text-red-600 hover:text-red-900">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                                No hay facturas recientes
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Gráfico de ventas anuales
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('yearlySalesChart').getContext('2d');
        
        // Datos de ejemplo - en un caso real, estos vendrían de tu controlador
        const months = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
        
        // Obtener datos del servidor a través de una ruta API o pasarlos desde el controlador
        // Por ahora usaremos datos de ejemplo
        const salesData = Array.from({length: 12}, () => Math.floor(Math.random() * 10000));
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Ventas S/',
                    data: salesData,
                    borderColor: 'rgb(79, 70, 229)',
                    tension: 0.3,
                    fill: true,
                    backgroundColor: 'rgba(79, 70, 229, 0.1)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'S/ ' + context.raw.toLocaleString('es-PE');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'S/ ' + value.toLocaleString('es-PE');
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endpush

<style>
    .shadow-custom {
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }
    .hover-scale {
        transition: transform 0.2s;
    }
    .hover-scale:hover {
        transform: translateY(-2px);
    }
</style>
@endsection
