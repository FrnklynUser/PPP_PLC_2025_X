@extends('layouts.admin')

@section('title', 'Crear Guía de Remisión')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Crear Nueva Guía de Remisión</h1>
                <p class="text-gray-600">Completa el formulario para registrar un nuevo despacho</p>
            </div>
            <a href="{{ route('guias-remision.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Volver
            </a>
        </div>
    </div>

    <!-- Alerts -->
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Error al guardar</h3>
                    <ul class="mt-2 list-disc list-inside text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <form method="POST" action="{{ route('guias-remision.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="p-6">
                <!-- Sección 1: Información de Traslado -->
                <div class="mb-8">
                    <div class="flex items-center mb-6">
                        <div class="flex-shrink-0 w-10 h-10 flex items-center justify-center rounded-full bg-red-100 text-red-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h2 class="ml-4 text-lg font-semibold text-gray-900">Información de Traslado</h2>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Motivo de Traslado -->
                        <div>
                            <label for="motivo_traslado" class="block text-sm font-semibold text-gray-700 mb-2">Motivo de Traslado</label>
                            <input id="motivo_traslado" type="text" name="motivo_traslado" value="{{ old('motivo_traslado') }}" required 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition" 
                                   placeholder="Ej: Venta de materiales">
                            @error('motivo_traslado')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Fecha de Traslado -->
                        <div>
                            <label for="fecha_traslado" class="block text-sm font-semibold text-gray-700 mb-2">Fecha de Traslado</label>
                            <input id="fecha_traslado" type="date" name="fecha_traslado" value="{{ old('fecha_traslado') }}" required 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                            @error('fecha_traslado')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Punto de Partida -->
                        <div>
                            <label for="punto_partida" class="block text-sm font-semibold text-gray-700 mb-2">Punto de Partida</label>
                            <input id="punto_partida" type="text" name="punto_partida" value="{{ old('punto_partida') }}" required 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition" 
                                   placeholder="Ej: Almacén central">
                            @error('punto_partida')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Punto de Llegada -->
                        <div>
                            <label for="punto_llegada" class="block text-sm font-semibold text-gray-700 mb-2">Punto de Llegada</label>
                            <input id="punto_llegada" type="text" name="punto_llegada" value="{{ old('punto_llegada') }}" required 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition" 
                                   placeholder="Ej: Sucursal Lima">
                            @error('punto_llegada')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr class="my-8 border-gray-200">

                <!-- Sección 2: Documentación -->
                <div class="mb-8">
                    <div class="flex items-center mb-6">
                        <div class="flex-shrink-0 w-10 h-10 flex items-center justify-center rounded-full bg-blue-100 text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <h2 class="ml-4 text-lg font-semibold text-gray-900">Documentación</h2>
                    </div>
                    
                    <div class="grid grid-cols-1 gap-6">
                        <!-- Factura -->
                        <div>
                            <label for="factura_id" class="block text-sm font-semibold text-gray-700 mb-2">Factura Asociada</label>
                            <select id="factura_id" name="factura_id" required 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                <option value="">Seleccione una factura</option>
                                @foreach($facturas as $factura)
                                    <option value="{{ $factura->id }}" {{ old('factura_id') == $factura->id ? 'selected' : '' }}>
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
                    </div>
                </div>

                <hr class="my-8 border-gray-200">

                <!-- Sección 3: Recursos de Transporte -->
                <div class="mb-8">
                    <div class="flex items-center mb-6">
                        <div class="flex-shrink-0 w-10 h-10 flex items-center justify-center rounded-full bg-purple-100 text-purple-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <h2 class="ml-4 text-lg font-semibold text-gray-900">Recursos de Transporte</h2>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Empresa de Transporte -->
                        <div>
                            <label for="empresa_transporte_id" class="block text-sm font-semibold text-gray-700 mb-2">Empresa de Transporte</label>
                            <select id="empresa_transporte_id" name="empresa_transporte_id" required 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                <option value="">Seleccione una empresa</option>
                                @foreach($empresas as $empresa)
                                    <option value="{{ $empresa->id }}" {{ old('empresa_transporte_id') == $empresa->id ? 'selected' : '' }}>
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
                            <label for="camion_id" class="block text-sm font-semibold text-gray-700 mb-2">Camión</label>
                            <select id="camion_id" name="camion_id" required 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                <option value="">Seleccione un camión</option>
                            </select>
                            @error('camion_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Chofer -->
                        <div>
                            <label for="chofer_id" class="block text-sm font-semibold text-gray-700 mb-2">Chofer</label>
                            <select id="chofer_id" name="chofer_id" required 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                <option value="">Seleccione un chofer</option>
                            </select>
                            @error('chofer_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 px-6 py-4 flex items-center justify-between border-t border-gray-200">
                <a href="{{ route('guias-remision.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancelar
                </a>
                <button type="submit" class="inline-flex items-center px-6 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg hover:from-red-700 hover:to-red-800 transition duration-200 shadow-lg hover:shadow-xl font-semibold">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Crear Guía de Remisión
                </button>
            </div>
        </form>
    </div>
</div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const empresaSelect = document.getElementById('empresa_transporte_id');
        const camionSelect = document.getElementById('camion_id');
        const choferSelect = document.getElementById('chofer_id');
        
        empresaSelect.addEventListener('change', function() {
            const empresaId = this.value;
            
            // Clear previous options
            camionSelect.innerHTML = '<option value="">Seleccione un camión</option>';
            choferSelect.innerHTML = '<option value="">Seleccione un chofer</option>';
            
            if (empresaId) {
                // Fetch camiones and choferes for the selected empresa
                fetch(`/api/empresa/${empresaId}/transportes`)
                    .then(response => response.json())
                    .then(data => {
                        // Populate camiones
                        data.camiones.forEach(camion => {
                            const option = document.createElement('option');
                            option.value = camion.id;
                            option.textContent = `${camion.marca} - ${camion.placa}`;
                            camionSelect.appendChild(option);
                        });
                        
                        // Populate choferes
                        data.choferes.forEach(chofer => {
                            const option = document.createElement('option');
                            option.value = chofer.id;
                            option.textContent = chofer.nombre;
                            choferSelect.appendChild(option);
                        });
                    })
                    .catch(error => console.error('Error:', error));
            }
        });
    });
</script>
@endsection