<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cliente</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">RUC</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase"># Facturas</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Facturado</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($data as $cliente)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $cliente->nombre }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $cliente->ruc }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $cliente->numero_facturas }}</td>
                    <td class="px-6 py-4 whitespace-nowrap font-semibold">S/ {{ number_format($cliente->total_facturado, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-4">No se encontraron clientes para los filtros seleccionados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
