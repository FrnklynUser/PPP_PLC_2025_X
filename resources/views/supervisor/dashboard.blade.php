<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel de Supervisor') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h2 class="text-2xl font-semibold mb-6">Bienvenido al Panel de Supervisor</h2>
                    <p class="text-gray-600 mb-8">Desde aquí puedes supervisar y gestionar los movimientos de materiales, ajustes de inventario y despachos.</p>

                    <!-- Cards de Funciones Principales -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
                        <!-- Card: Ajustes -->
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-4 rounded-lg shadow-sm border border-blue-200">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="font-semibold text-gray-800">Ajustes Pendientes</h4>
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                            <a href="{{ route('ajustes.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Revisar y aprobar →</a>
                        </div>

                        <!-- Card: Conteo Físico -->
                        <div class="bg-gradient-to-br from-green-50 to-green-100 p-4 rounded-lg shadow-sm border border-green-200">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="font-semibold text-gray-800">Conteo Físico</h4>
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <a href="{{ route('conteo.fisico') }}" class="text-green-600 hover:text-green-800 text-sm font-medium">Realizar conteo →</a>
                        </div>

                        <!-- Card: Guías de Remisión -->
                        <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-4 rounded-lg shadow-sm border border-purple-200">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="font-semibold text-gray-800">Guías de Remisión</h4>
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <a href="{{ route('logistica.dashboard') }}" class="text-purple-600 hover:text-purple-800 text-sm font-medium">Ver logística →</a>
                        </div>

                        <!-- Card: Facturas -->
                        <div class="bg-gradient-to-br from-orange-50 to-orange-100 p-4 rounded-lg shadow-sm border border-orange-200">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="font-semibold text-gray-800">Facturas</h4>
                                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <a href="{{ route('facturas.index') }}" class="text-orange-600 hover:text-orange-800 text-sm font-medium">Ver facturas →</a>
                        </div>
                    </div>

                    <!-- Sección de Movimientos Recientes -->
                    <div class="mt-12">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-800">Movimientos Recientes</h3>
                            <a href="{{ route('supervisor.movimientos.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                Ver todos
                            </a>
                        </div>

                        <div class="bg-white shadow overflow-hidden sm:rounded-md">
                            <ul class="divide-y divide-gray-200">
                                @forelse(\App\Models\MovimientoInventario::latest()->take(5)->get() as $movimiento)
                                    <li>
                                        <a href="#" class="block hover:bg-gray-50">
                                            <div class="px-4 py-4 sm:px-6">
                                                <div class="flex items-center justify-between">
                                                    <p class="text-sm font-medium text-blue-600 truncate">
                                                        {{ $movimiento->tipo_movimiento === 'entrada' ? 'Entrada' : 'Salida' }} de Material
                                                    </p>
                                                    <div class="ml-2 flex-shrink-0 flex">
                                                        <p class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                            {{ $movimiento->tipo_movimiento === 'entrada' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                            {{ $movimiento->tipo_movimiento }}
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="mt-2 sm:flex sm:justify-between">
                                                    <div class="sm:flex">
                                                        <p class="flex items-center text-sm text-gray-500">
                                                            <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                            </svg>
                                                            {{ $movimiento->created_at->format('d/m/Y H:i') }}
                                                        </p>
                                                    </div>
                                                    <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                                        <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                                        </svg>
                                                        {{ $movimiento->cantidad }} unidades
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                @empty
                                    <li class="p-4 text-center text-gray-500">
                                        No hay movimientos recientes
                                    </li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>