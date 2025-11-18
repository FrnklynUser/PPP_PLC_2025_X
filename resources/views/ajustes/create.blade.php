@extends('layouts.admin')

@section('title', 'Crear Solicitud de Ajuste')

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
                    <a href="{{ route('ajustes.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-primary-600 md:ml-2">Ajustes</a>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Crear</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Crear Solicitud de Ajuste</h1>
        <p class="text-gray-600">Documenta las diferencias encontradas entre el conteo físico y el sistema</p>
    </div>

    <!-- Error Messages -->
    @if ($errors->any())
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-5 rounded-lg">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-red-500 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <div class="text-sm text-red-700">
                    <p class="font-medium mb-2">Verifica los siguientes errores:</p>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Formulario -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-6 py-4">
            <h2 class="text-xl font-semibold text-white">Información del Ajuste</h2>
        </div>

        <form method="POST" action="{{ route('ajustes.store') }}" class="p-6 space-y-7">
            @csrf

                <!-- Material Selection -->
                <div>
                    <label for="material_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        Material <span class="text-red-500">*</span>
                    </label>
                    <select name="material_id" id="material_id" class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 @error('material_id') border-red-500 @enderror" required onchange="updateCantidadSistema()">
                        <option value="">Seleccione un material</option>
                        @foreach($materiales as $material)
                            <option value="{{ $material->id }}" data-stock="{{ $material->stock_actual }}">
                                {{ $material->nombre }} (Stock Actual: {{ number_format($material->stock_actual, 2) }})
                            </option>
                        @endforeach
                    </select>
                    @error('material_id') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Stock System y Physical Count en 2 columnas -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-7">
                    <!-- Stock System -->
                    <div>
                        <label for="cantidad_sistema" class="block text-sm font-semibold text-gray-700 mb-2">
                            Cantidad en Sistema
                        </label>
                        <input type="number" name="cantidad_sistema" id="cantidad_sistema" class="block w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 cursor-not-allowed transition duration-200 @error('cantidad_sistema') border-red-500 @enderror" readonly value="0">
                        <p class="mt-2 text-xs text-gray-500">Se completa automáticamente al seleccionar un material</p>
                        @error('cantidad_sistema') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Physical Count -->
                    <div>
                        <label for="cantidad_fisica" class="block text-sm font-semibold text-gray-700 mb-2">
                            Cantidad Física (Conteo) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="cantidad_fisica" id="cantidad_fisica" class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 @error('cantidad_fisica') border-red-500 @enderror" required onchange="calcularDiferencia()" value="{{ old('cantidad_fisica') }}" placeholder="Ingrese la cantidad contada" step="0.01">
                        @error('cantidad_fisica') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Difference Display -->
                <div class="p-5 rounded-lg border-2 border-gray-200 bg-gray-50" id="diferencia-container">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 font-medium">Diferencia Detectada</p>
                            <p class="text-3xl font-bold text-gray-900 mt-1"><span id="diferencia">0</span> unidades</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-gray-600" id="diferencia-tipo">Sin diferencia</p>
                            <p class="text-xs text-gray-500 mt-1" id="diferencia-texto">Stock coincide</p>
                        </div>
                    </div>
                </div>

                <!-- Reason -->
                <div>
                    <label for="motivo" class="block text-sm font-semibold text-gray-700 mb-2">
                        Motivo del Ajuste <span class="text-red-500">*</span>
                    </label>
                    <textarea name="motivo" id="motivo" class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 @error('motivo') border-red-500 @enderror" rows="4" required placeholder="Explique el motivo del ajuste: pérdida, daño, robo, error de conteo, etc.">{{ old('motivo') }}</textarea>
                    @error('motivo') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <br>
                <!-- Info Box -->
                <div class="bg-blue-50 border-l-4 border-blue-500 p-5 rounded-lg">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div class="text-sm text-blue-700">
                            <p class="font-medium mb-1">Información importante:</p>
                            <ul class="list-disc list-inside space-y-1">
                                <li>Esta solicitud será enviada a revisión</li>
                                <li>Un supervisor o administrador debe aprobarla antes de aplicarse al inventario</li>
                                <li>Asegúrate de que el conteo físico sea preciso</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end gap-4 pt-7 border-t border-gray-200">
                    <a href="{{ route('ajustes.index') }}" class="inline-flex items-center px-6 py-3 bg-white border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Cancelar
                    </a>
                    <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-primary-600 to-primary-700 text-white font-medium rounded-lg hover:from-primary-700 hover:to-primary-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition duration-200 shadow-lg hover:shadow-xl">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Crear Solicitud
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function updateCantidadSistema() {
    const select = document.getElementById('material_id');
    const stockInput = document.getElementById('cantidad_sistema');
    const selectedOption = select.options[select.selectedIndex];

    if (selectedOption.value) {
        const stock = parseFloat(selectedOption.dataset.stock) || 0;
        stockInput.value = stock.toFixed(2);
        calcularDiferencia();
    } else {
        stockInput.value = '0';
        document.getElementById('diferencia').textContent = '0';
    }
}

function calcularDiferencia() {
    const cantidadSistema = parseFloat(document.getElementById('cantidad_sistema').value) || 0;
    const cantidadFisica = parseFloat(document.getElementById('cantidad_fisica').value) || 0;
    const diferencia = cantidadFisica - cantidadSistema;

    const container = document.getElementById('diferencia-container');
    const diferenciaSpan = document.getElementById('diferencia');
    const tipoTexto = document.getElementById('diferencia-tipo');
    const descripcionTexto = document.getElementById('diferencia-texto');

    diferenciaSpan.textContent = Math.abs(diferencia).toFixed(2);

    if (diferencia > 0) {
        // Ganancia - Verde
        container.style.backgroundColor = '#d1fae5';
        container.style.borderColor = '#10b981';
        tipoTexto.textContent = 'Ganancia';
        tipoTexto.className = 'text-sm font-semibold text-green-700';
        descripcionTexto.textContent = 'Stock físico mayor al sistema';
        descripcionTexto.className = 'text-xs text-green-600 mt-1';
    } else if (diferencia < 0) {
        // Pérdida - Rojo
        container.style.backgroundColor = '#fee2e2';
        container.style.borderColor = '#ef4444';
        tipoTexto.textContent = 'Pérdida';
        tipoTexto.className = 'text-sm font-semibold text-red-700';
        descripcionTexto.textContent = 'Stock físico menor al sistema';
        descripcionTexto.className = 'text-xs text-red-600 mt-1';
    } else {
        // Sin diferencia - Gris
        container.style.backgroundColor = '#f9fafb';
        container.style.borderColor = '#e5e7eb';
        tipoTexto.textContent = 'Sin diferencia';
        tipoTexto.className = 'text-sm font-semibold text-gray-600';
        descripcionTexto.textContent = 'Stock coincide';
        descripcionTexto.className = 'text-xs text-gray-500 mt-1';
    }
}
</script>
@endpush
