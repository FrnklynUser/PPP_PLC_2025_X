<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Material</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipo</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cantidad</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Descripción</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($data as $movimiento)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $movimiento->fecha_movimiento->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $movimiento->material->nombre }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $movimiento->tipo_movimiento == 'entrada' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ ucfirst($movimiento->tipo_movimiento) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $movimiento->cantidad }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $movimiento->descripcion }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4">No se encontraron movimientos para los filtros seleccionados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
