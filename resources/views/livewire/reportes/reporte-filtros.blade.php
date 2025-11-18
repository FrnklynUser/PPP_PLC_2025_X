<div class="bg-white rounded-2xl shadow-lg border border-gray-200">
    <div class="px-6 py-6 space-y-6">
        <!-- Filtros -->
        <div>
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-xl font-semibold text-gray-800">Filtros avanzados</h3>
                </div>
                <button wire:click="generarReporte" class="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg shadow hover:bg-primary-700 transition duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Generar Reporte
                </button>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-4">
                <div>
                    <label for="tipo_reporte" class="block text-sm font-medium text-gray-700">Tipo de Reporte</label>
                    <select id="tipo_reporte" wire:model="tipo_reporte" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-primary-500 focus:border-primary-500">
                        <option value="movimientos_rango">Movimientos por Rango</option>
                        <option value="entradas_vs_salidas">Entradas vs Salidas</option>
                        <option value="clientes_activos">Clientes más Activos</option>
                        <option value="rendimiento_logistica">Rendimiento Chofer/Camión</option>
                    </select>
                </div>
                <div>
                    <label for="fecha_inicio" class="block text-sm font-medium text-gray-700">Fecha Inicio</label>
                    <input type="date" id="fecha_inicio" wire:model="fecha_inicio" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div>
                    <label for="fecha_fin" class="block text-sm font-medium text-gray-700">Fecha Fin</label>
                    <input type="date" id="fecha_fin" wire:model="fecha_fin" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div>
                    <label for="material_id" class="block text-sm font-medium text-gray-700">Material (Opcional)</label>
                    <select id="material_id" wire:model="material_id" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-primary-500 focus:border-primary-500">
                        <option value="">Todos los materiales</option>
                        @foreach($materiales as $material)
                            <option value="{{ $material->id }}">{{ $material->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="tipo_movimiento" class="block text-sm font-medium text-gray-700">Tipo</label>
                    <select id="tipo_movimiento" wire:model="tipo_movimiento" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-primary-500 focus:border-primary-500">
                        <option value="">Todos</option>
                        <option value="entrada">Entrada</option>
                        <option value="salida">Salida</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mt-4">
                <button wire:click="exportXlsx" class="inline-flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700 transition duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m0 0l-4-4m4 4l4-4" />
                    </svg>
                    Exportar XLSX
                </button>
                <button wire:click="exportCsv" class="inline-flex items-center justify-center px-4 py-2 bg-yellow-500 text-white rounded-lg shadow hover:bg-yellow-600 transition duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m0 0l-4-4m4 4l4-4" />
                    </svg>
                    Exportar CSV
                </button>
                <button wire:click="exportPdf" class="inline-flex items-center justify-center px-4 py-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700 transition duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m0 0l-4-4m4 4l4-4" />
                    </svg>
                    Exportar PDF
                </button>
                <button wire:click="generarReporte" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v8m0 0l-3-3m3 3l3-3" />
                    </svg>
                    Actualizar vista
                </button>
            </div>
        </div>

        <!-- Resultados -->
        <div>
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-xl font-semibold text-gray-800">Resultados</h3>
                    <p class="text-sm text-gray-500">Visualiza los datos generados según los filtros aplicados.</p>
                </div>
                <div wire:loading wire:target="generarReporte" class="text-sm text-gray-500">Cargando reporte...</div>
            </div>

            <div wire:loading.remove wire:target="generarReporte">
                @if($tipo_reporte == 'movimientos_rango')
                    @include('reportes.partials.tabla-movimientos')
                @elseif($tipo_reporte == 'entradas_vs_salidas')
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Día</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Entradas</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Salidas</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Balance Neto</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @forelse($data as $row)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($row->dia)->format('d/m/Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $row->total_entradas }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $row->total_salidas }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $row->total_entradas - $row->total_salidas }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-6 text-gray-500">No hay datos para los filtros seleccionados.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @elseif($tipo_reporte == 'clientes_activos')
                    @include('reportes.partials.tabla-clientes-activos')
                @elseif($tipo_reporte == 'rendimiento_logistica')
                    @include('reportes.partials.tabla-rendimiento-logistica')
                @endif
            </div>
        </div>
    </div>
</div>