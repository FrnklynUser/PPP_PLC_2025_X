@extends('layouts.admin')

@section('title', 'Editar Material')

@section('content')
<div class="container mx-auto px-6 py-6 max-w-5xl">
    <!-- Breadcrumb -->
    <nav class="flex mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-primary-600">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                    </svg>
                    Dashboard
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <a href="{{ route('admin.materials.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-primary-600 md:ml-2">Materiales</a>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Editar</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Editar Material</h1>
        <p class="text-gray-600">Actualiza la información del material: <span class="font-semibold text-primary-600">{{ $material->nombre }}</span></p>
    </div>

    <!-- Formulario -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-6 py-4">
            <h2 class="text-xl font-semibold text-white">Información del Material</h2>
        </div>

        <form action="{{ route('admin.materials.update', $material) }}" method="POST" class="p-6 space-y-7">
            @csrf
            @method('PUT')

            <!-- Nombre -->
            <div>
                <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-2">
                    Nombre del Material <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="nombre"
                       name="nombre"
                       value="{{ old('nombre', $material->nombre) }}"
                       required
                       class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 @error('nombre') border-red-500 @enderror"
                       placeholder="Ej: Plástico PET">
                @error('nombre')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Descripción -->
            <div>
                <label for="descripcion" class="block text-sm font-semibold text-gray-700 mb-2">
                    Descripción
                </label>
                <textarea id="descripcion"
                          name="descripcion"
                          rows="4"
                          class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 @error('descripcion') border-red-500 @enderror"
                          placeholder="Describe las características del material...">{{ old('descripcion', $material->descripcion) }}</textarea>
                @error('descripcion')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Unidad de Medida y Proveedor en 2 columnas -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Unidad de Medida -->
                <div>
                    <label for="unidad_medida" class="block text-sm font-semibold text-gray-700 mb-2">
                        Unidad de Medida <span class="text-red-500">*</span>
                    </label>
                    <select id="unidad_medida"
                            name="unidad_medida"
                            required
                            class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 @error('unidad_medida') border-red-500 @enderror">
                        <option value="">Seleccionar...</option>
                        <option value="Kilogramo" {{ old('unidad_medida', $material->unidad_medida) == 'Kilogramo' ? 'selected' : '' }}>Kilogramo (kg)</option>
                        <option value="Tonelada" {{ old('unidad_medida', $material->unidad_medida) == 'Tonelada' ? 'selected' : '' }}>Tonelada (t)</option>
                        <option value="Unidad" {{ old('unidad_medida', $material->unidad_medida) == 'Unidad' ? 'selected' : '' }}>Unidad</option>
                        <option value="Metro" {{ old('unidad_medida', $material->unidad_medida) == 'Metro' ? 'selected' : '' }}>Metro (m)</option>
                        <option value="Metro Cuadrado" {{ old('unidad_medida', $material->unidad_medida) == 'Metro Cuadrado' ? 'selected' : '' }}>Metro Cuadrado (m²)</option>
                        <option value="Litro" {{ old('unidad_medida', $material->unidad_medida) == 'Litro' ? 'selected' : '' }}>Litro (L)</option>
                    </select>
                    @error('unidad_medida')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Proveedor -->
                <div>
                    <label for="proveedor_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        Proveedor Principal
                    </label>
                    <select id="proveedor_id"
                            name="proveedor_id"
                            class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 @error('proveedor_id') border-red-500 @enderror">
                        <option value="">Sin proveedor específico</option>
                        @foreach($proveedores as $proveedor)
                            <option value="{{ $proveedor->id }}" {{ old('proveedor_id', $material->proveedor_id) == $proveedor->id ? 'selected' : '' }}>
                                {{ $proveedor->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('proveedor_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <br>
            <!-- Agregar Stock -->
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg">
                <label for="cantidad_agregar" class="block text-sm font-semibold text-gray-700 mb-3">
                    <svg class="w-5 h-5 inline-block mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Agregar Stock (Ingreso de Mercancía)
                </label>
                <p class="text-xs text-blue-600 mb-3">Ingresa la cantidad a sumar al stock actual ({{ number_format($material->stock_actual, 2) }} {{ $material->unidad_medida }}):</p>
                <input type="number"
                       id="cantidad_agregar"
                       name="cantidad_agregar"
                       step="0.01"
                       min="0"
                       value="{{ old('cantidad_agregar', 0) }}"
                       class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 @error('cantidad_agregar') border-red-500 @enderror"
                       placeholder="Ej: 100">
                <p class="text-xs text-gray-500 mt-2">Nuevo stock será: {{ number_format($material->stock_actual, 2) }} + ingreso = Total</p>
                @error('cantidad_agregar')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <br>
            <!-- Info Box con estadísticas -->
            <div class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded-lg">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-amber-500 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <div class="text-sm text-amber-700">
                        <p class="font-medium mb-1">Advertencia:</p>
                        <p>Este material tiene <strong>{{ $material->movimientosInventario()->count() }}</strong> movimientos de inventario registrados. Cambiar la unidad de medida puede afectar los cálculos históricos.</p>
                    </div>
                </div>
            </div>

            <!-- Estadísticas del Material -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 bg-gray-50 rounded-lg">
                <div class="text-center">
                    <p class="text-sm text-gray-600 mb-1">Stock Actual</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($material->stock_actual, 2) }}</p>
                    <p class="text-xs text-gray-500">{{ $material->unidad_medida }}</p>
                </div>
                <div class="text-center">
                    <p class="text-sm text-gray-600 mb-1">Movimientos</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $material->movimientosInventario()->count() }}</p>
                    <p class="text-xs text-gray-500">Registros</p>
                </div>
                <div class="text-center">
                    <p class="text-sm text-gray-600 mb-1">Última Actualización</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $material->updated_at->diffForHumans() }}</p>
                    <p class="text-xs text-gray-500">{{ $material->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            <!-- Botones de acción -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.materials.index') }}"
                   class="inline-flex items-center px-6 py-3 bg-white border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    Cancelar
                </a>
                <button type="submit"
                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-primary-600 to-primary-700 text-white font-medium rounded-lg hover:from-primary-700 hover:to-primary-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition duration-200 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Actualizar Material
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
