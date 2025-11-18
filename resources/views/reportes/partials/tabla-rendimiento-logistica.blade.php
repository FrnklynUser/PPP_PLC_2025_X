<div class="space-y-8">
    <!-- Rendimiento por Chofer -->
    <div>
        <h5 class="text-lg font-semibold mb-2">Rendimiento por Chofer</h5>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Chofer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Guías de Remisión</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($dataChoferes as $chofer)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $chofer->chofer_nombre }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $chofer->total_guias }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center py-4">No se encontraron datos de rendimiento para choferes.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Rendimiento por Camión -->
    <div>
        <h5 class="text-lg font-semibold mb-2">Rendimiento por Camión</h5>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Camión (Placa)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Marca</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Guías de Remisión</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($dataCamiones as $camion)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $camion->camion_placa }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $camion->camion_marca }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $camion->total_guias }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4">No se encontraron datos de rendimiento para camiones.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
