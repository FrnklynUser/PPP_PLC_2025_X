<div>
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <!-- Header con filtros -->
        <div class="p-4 bg-gray-50 border-b">
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4">
                <!-- Filtro Tipo -->
                <select wire:model.live="filterTipo" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="">Todos los Tipos</option>
                    <option value="entrada">Entrada</option>
                    <option value="salida">Salida</option>
                    <option value="ajuste">Ajuste</option>
                </select>

                <!-- Filtro Material -->
                <select wire:model.live="filterMaterial" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="">Todos los Materiales</option>
                    @foreach($allMaterials as $material)
                        <option value="{{ $material->id }}">{{ $material->nombre }}</option>
                    @endforeach
                </select>

                <!-- Filtro Usuario -->
                <select wire:model.live="filterUser" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="">Todos los Usuarios</option>
                    @foreach($allUsers as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>

                <!-- Filtro Fecha Desde -->
                <input type="date" wire:model.live="filterFechaDesde" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">

                <!-- Filtro Fecha Hasta -->
                <input type="date" wire:model.live="filterFechaHasta" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
            </div>
             <div class="mt-4">
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Buscar por descripción del movimiento..." class="block w-full pl-4 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
        </div>

        <!-- Tabla de movimientos -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" wire:click="sortBy('fecha_movimiento')">
                            Fecha
                            @if($sortField === 'fecha_movimiento') <span class="ml-1">{{ $sortDirection === 'asc' ? '▲' : '▼' }}</span> @endif
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" wire:click="sortBy('tipo_movimiento')">
                            Tipo
                            @if($sortField === 'tipo_movimiento') <span class="ml-1">{{ $sortDirection === 'asc' ? '▲' : '▼' }}</span> @endif
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" wire:click="sortBy('material_id')">
                            Material
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" wire:click="sortBy('cantidad')">
                            Cantidad
                            @if($sortField === 'cantidad') <span class="ml-1">{{ $sortDirection === 'asc' ? '▲' : '▼' }}</span> @endif
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" wire:click="sortBy('status')">
                            Estado
                             @if($sortField === 'status') <span class="ml-1">{{ $sortDirection === 'asc' ? '▲' : '▼' }}</span> @endif
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" wire:click="sortBy('user_id')">
                            Usuario
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($movimientos as $movimiento)
                        <tr wire:key="{{ $movimiento->id }}" class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $movimiento->fecha_movimiento->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @switch($movimiento->tipo_movimiento)
                                        @case('entrada') bg-green-100 text-green-800 @break
                                        @case('salida') bg-red-100 text-red-800 @break
                                        @case('ajuste') bg-yellow-100 text-yellow-800 @break
                                    @endswitch
                                ">
                                    {{ ucfirst($movimiento->tipo_movimiento) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 font-semibold">{{ $movimiento->material->nombre }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold {{ $movimiento->tipo_movimiento == 'salida' ? 'text-red-600' : 'text-green-600' }}">
                                {{ $movimiento->tipo_movimiento == 'salida' ? '-' : '+' }}{{ number_format($movimiento->cantidad, 2) }}
                            </td>
                             <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $movimiento->status == 'aprobado' ? 'bg-blue-100 text-blue-800' : 'bg-orange-100 text-orange-800' }}">
                                    {{ ucfirst($movimiento->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $movimiento->user->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">No se encontraron movimientos</h3>
                                    <p class="mt-1 text-sm text-gray-500">Intenta ajustar los filtros de búsqueda.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        @if ($movimientos->hasPages())
            <div class="p-4 bg-gray-50 border-t">
                {{ $movimientos->links() }}
            </div>
        @endif
    </div>
</div>