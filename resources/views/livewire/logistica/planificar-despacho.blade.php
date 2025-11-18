<div class="p-6">
    @if (session('success'))
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
            <p class="text-green-700">{{ session('success') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <ul class="list-disc list-inside text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h3 class="text-2xl font-bold mb-6 text-gray-900">Crear Nueva Guía de Remisión</h3>

    <form wire:submit.prevent="crearGuia" class="space-y-6">
        <!-- Factura Selection -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Factura</label>
                <select wire:model.live="factura_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="">Seleccione una factura</option>
                    @foreach($facturas as $factura)
                        <option value="{{ $factura->id }}">
                            {{ $factura->numero_factura }} - {{ $factura->cliente?->nombre ?? $factura->proveedor?->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('factura_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Motivo del Traslado</label>
                <input type="text" wire:model.defer="motivo_traslado" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Venta, Devolución, Transferencia, etc." required>
                @error('motivo_traslado') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Empresa y Fechas -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Empresa de Transporte</label>
                <select wire:model.live="empresa_transporte_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="">Seleccione una empresa</option>
                    @foreach($empresas as $empresa)
                        <option value="{{ $empresa->id }}">{{ $empresa->nombre_razon_social }}</option>
                    @endforeach
                </select>
                @error('empresa_transporte_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Fecha de Traslado</label>
                <input type="date" wire:model.defer="fecha_traslado" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                @error('fecha_traslado') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Camión y Chofer -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Camión</label>
                <select wire:model.defer="camion_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required {{ empty($camiones) ? 'disabled' : '' }}>
                    <option value="">{{ empty($camiones) ? 'Seleccione una empresa primero' : 'Seleccione un camión' }}</option>
                    @foreach($camiones as $camion)
                        <option value="{{ $camion->id }}">{{ $camion->marca }} {{ $camion->modelo }} - {{ $camion->placa }}</option>
                    @endforeach
                </select>
                @error('camion_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Chofer</label>
                <select wire:model.defer="chofer_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required {{ empty($choferes) ? 'disabled' : '' }}>
                    <option value="">{{ empty($choferes) ? 'Seleccione una empresa primero' : 'Seleccione un chofer' }}</option>
                    @foreach($choferes as $chofer)
                        <option value="{{ $chofer->id }}">{{ $chofer->nombre }} {{ $chofer->apellidos }} - {{ $chofer->licencia }}</option>
                    @endforeach
                </select>
                @error('chofer_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Puntos de Partida y Llegada -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Punto de Partida</label>
                <input type="text" wire:model.defer="punto_partida" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ej: Almacén Central" required>
                @error('punto_partida') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Punto de Llegada</label>
                <input type="text" wire:model.defer="punto_llegada" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ej: Sucursal Norte" required>
                @error('punto_llegada') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Botón Submit -->
        <div class="flex gap-4 pt-4">
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition">
                Crear Guía de Remisión
            </button>
            <button type="button" wire:click="resetForm" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 font-medium transition">
                Limpiar
            </button>
        </div>
    </form>

    <!-- Resumen de Últimas Guías Creadas -->
    <div class="mt-12 pt-8 border-t border-gray-200">
        <h4 class="text-xl font-bold mb-4 text-gray-900">Últimas Guías Creadas</h4>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Número Guía</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Factura</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Empresa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Chofer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse(\App\Models\GuiaRemision::latest()->take(5)->get() as $guia)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $guia->numero_guia }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $guia->factura->numero_factura }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $guia->empresaTransporte->nombre_razon_social }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $guia->chofer->nombre }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($guia->estado == 1)
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs font-semibold">Pendiente</span>
                                @elseif($guia->estado == 2)
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-semibold">En Tránsito</span>
                                @elseif($guia->estado == 3)
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-semibold">Entregado</span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-semibold">Cancelado</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $guia->created_at->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                                <a href="{{ route('guias-remision.show', $guia) }}" class="text-blue-600 hover:text-blue-800">Ver</a>
                                <a href="{{ route('guias-remision.pdf', $guia) }}" class="text-red-600 hover:text-red-800" target="_blank">PDF</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">No hay guías creadas aún</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
