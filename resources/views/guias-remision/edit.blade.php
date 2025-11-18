<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Guía de Remisión: {{ $guiaRemision->numero_guia }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="mb-6">
                        <a href="{{ route('guias-remision.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                            &larr; Volver a Guías de Remisión
                        </a>
                    </div>

                    @if ($errors->any())
                        <div class="mb-4">
                            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                                <strong class="font-bold">¡Oops!</strong>
                                <span class="block sm:inline">Hubo algunos problemas con tu entrada.</span>
                                <ul class="mt-3 list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('guias-remision.update', $guiaRemision) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Motivo de Traslado -->
                            <div>
                                <label for="motivo_traslado" class="block font-medium text-sm text-gray-700">Motivo de Traslado</label>
                                <input id="motivo_traslado" type="text" name="motivo_traslado" value="{{ old('motivo_traslado', $guiaRemision->motivo_traslado) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('motivo_traslado')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Fecha de Traslado -->
                            <div>
                                <label for="fecha_traslado" class="block font-medium text-sm text-gray-700">Fecha de Traslado</label>
                                <input id="fecha_traslado" type="date" name="fecha_traslado" value="{{ old('fecha_traslado', $guiaRemision->fecha_traslado ? $guiaRemision->fecha_traslado->format('Y-m-d') : '') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('fecha_traslado')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Punto de Partida -->
                            <div>
                                <label for="punto_partida" class="block font-medium text-sm text-gray-700">Punto de Partida</label>
                                <input id="punto_partida" type="text" name="punto_partida" value="{{ old('punto_partida', $guiaRemision->punto_partida) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('punto_partida')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Punto de Llegada -->
                            <div>
                                <label for="punto_llegada" class="block font-medium text-sm text-gray-700">Punto de Llegada</label>
                                <input id="punto_llegada" type="text" name="punto_llegada" value="{{ old('punto_llegada', $guiaRemision->punto_llegada) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('punto_llegada')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Factura -->
                            <div>
                                <label for="factura_id" class="block font-medium text-sm text-gray-700">Factura Asociada</label>
                                <select id="factura_id" name="factura_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="">Seleccione una factura</option>
                                    @foreach($facturas as $factura)
                                        <option value="{{ $factura->id }}" {{ old('factura_id', $guiaRemision->factura_id) == $factura->id ? 'selected' : '' }}>
                                            {{ $factura->numero_factura }} - 
                                            @if($factura->cliente)
                                                {{ $factura->cliente->nombre }} (Venta)
                                            @elseif($factura->proveedor)
                                                {{ $factura->proveedor->nombre }} (Compra)
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('factura_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Empresa de Transporte -->
                            <div>
                                <label for="empresa_transporte_id" class="block font-medium text-sm text-gray-700">Empresa de Transporte</label>
                                <select id="empresa_transporte_id" name="empresa_transporte_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="">Seleccione una empresa</option>
                                    @foreach($empresas as $empresa)
                                        <option value="{{ $empresa->id }}" {{ old('empresa_transporte_id', $guiaRemision->empresa_transporte_id) == $empresa->id ? 'selected' : '' }}>
                                            {{ $empresa->nombre_razon_social }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('empresa_transporte_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Camión -->
                            <div>
                                <label for="camion_id" class="block font-medium text-sm text-gray-700">Camión</label>
                                <select id="camion_id" name="camion_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="">Seleccione un camión</option>
                                    @foreach($camiones as $camion)
                                        <option value="{{ $camion->id }}" {{ old('camion_id', $guiaRemision->camion_id) == $camion->id ? 'selected' : '' }}>
                                            {{ $camion->marca }} - {{ $camion->placa }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('camion_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Chofer -->
                            <div>
                                <label for="chofer_id" class="block font-medium text-sm text-gray-700">Chofer</label>
                                <select id="chofer_id" name="chofer_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="">Seleccione un chofer</option>
                                    @foreach($choferes as $chofer)
                                        <option value="{{ $chofer->id }}" {{ old('chofer_id', $guiaRemision->chofer_id) == $chofer->id ? 'selected' : '' }}>
                                            {{ $chofer->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('chofer_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Estado -->
                            <div>
                                <label for="estado" class="block font-medium text-sm text-gray-700">Estado</label>
                                <select id="estado" name="estado" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="1" {{ old('estado', $guiaRemision->estado) == 1 ? 'selected' : '' }}>Pendiente</option>
                                    <option value="2" {{ old('estado', $guiaRemision->estado) == 2 ? 'selected' : '' }}>En Tránsito</option>
                                    <option value="3" {{ old('estado', $guiaRemision->estado) == 3 ? 'selected' : '' }}>Entregado</option>
                                    <option value="4" {{ old('estado', $guiaRemision->estado) == 4 ? 'selected' : '' }}>Cancelado</option>
                                </select>
                                @error('estado')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-6">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Actualizar Guía de Remisión
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const empresaSelect = document.getElementById('empresa_transporte_id');
            const camionSelect = document.getElementById('camion_id');
            const choferSelect = document.getElementById('chofer_id');
            
            // Store the original camion and chofer options
            const originalCamionOptions = camionSelect.innerHTML;
            const originalChoferOptions = choferSelect.innerHTML;
            
            empresaSelect.addEventListener('change', function() {
                const empresaId = this.value;
                
                // If no empresa selected, restore original options
                if (!empresaId) {
                    camionSelect.innerHTML = originalCamionOptions;
                    choferSelect.innerHTML = originalChoferOptions;
                    return;
                }
                
                // Clear current options (except the first one)
                camionSelect.innerHTML = '<option value="">Seleccione un camión</option>';
                choferSelect.innerHTML = '<option value="">Seleccione un chofer</option>';
                
                // Fetch camiones and choferes for the selected empresa
                fetch(`/api/empresa/${empresaId}/transportes`)
                    .then(response => response.json())
                    .then(data => {
                        // Populate camiones
                        data.camiones.forEach(camion => {
                            const option = document.createElement('option');
                            option.value = camion.id;
                            option.textContent = `${camion.marca} - ${camion.placa}`;
                            if (camion.id == "{{ old('camion_id', $guiaRemision->camion_id) }}") {
                                option.selected = true;
                            }
                            camionSelect.appendChild(option);
                        });
                        
                        // Populate choferes
                        data.choferes.forEach(chofer => {
                            const option = document.createElement('option');
                            option.value = chofer.id;
                            option.textContent = chofer.nombre;
                            if (chofer.id == "{{ old('chofer_id', $guiaRemision->chofer_id) }}") {
                                option.selected = true;
                            }
                            choferSelect.appendChild(option);
                        });
                    })
                    .catch(error => console.error('Error:', error));
            });
        });
    </script>
</x-app-layout>