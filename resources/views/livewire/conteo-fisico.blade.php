<div>
    <div class="p-6 bg-white border-b border-gray-200">
        <h3 class="text-2xl font-bold mb-4">Conteo Físico de Inventario</h3>

        @if (session()->has('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        @if (session()->has('info'))
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('info') }}</span>
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Material</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock Sistema</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Conteo Físico</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Diferencia</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Motivo del Ajuste</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($materiales as $material)
                        @php
                            $stockSistema = $material->stock_actual;
                            $conteoFisico = $conteo[$material->id] ?? $stockSistema;
                            $diferencia = $conteoFisico - $stockSistema;
                            $alerta = abs($diferencia) >= $diferenciaUmbral;
                        @endphp
                        <tr class="{{ $alerta ? 'bg-red-100' : '' }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $material->nombre }}</div>
                                <div class="text-sm text-gray-500">{{ $material->descripcion }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $stockSistema }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="number" step="any" wire:model.lazy="conteo.{{ $material->id }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold {{ $diferencia != 0 ? ($diferencia > 0 ? 'text-green-600' : 'text-red-600') : '' }}">
                                {{ $diferencia }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($diferencia != 0)
                                    <input type="text" wire:model.defer="motivo.{{ $material->id }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" placeholder="Opcional">
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex justify-end">
            <button wire:click="generarAjustes" wire:loading.attr="disabled" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                <span wire:loading wire:target="generarAjustes" class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></span>
                Generar Solicitudes de Ajuste
            </button>
        </div>
    </div>
</div>