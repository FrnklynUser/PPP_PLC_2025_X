@extends('layouts.admin')

@section('title', 'Conteo Físico de Inventario')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Conteo Físico de Inventario</h1>
                <p class="text-gray-600">Realiza el conteo físico de materiales y compara con el stock del sistema</p>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm font-medium mb-1">Diferencias Detectadas</p>
                    <p class="text-3xl font-bold" id="totalDiferencias">0</p>
                </div>
                <div class="bg-white bg-opacity-20 rounded-lg p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm font-medium mb-1">Diferencias Críticas (&gt;20%)</p>
                    <p class="text-3xl font-bold" id="diferenciasAlerta">0</p>
                </div>
                <div class="bg-white bg-opacity-20 rounded-lg p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium mb-1">Sin Diferencia</p>
                    <p class="text-3xl font-bold" id="sinDiferencia">0</p>
                </div>
                <div class="bg-white bg-opacity-20 rounded-lg p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden mb-8">
        <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-6 py-4">
            <h2 class="text-xl font-semibold text-white">Materiales para Conteo</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Material</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Stock Sistema</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Stock Físico</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Diferencia</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Estado</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse(\App\Models\Material::all() as $material)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-semibold text-gray-900">{{ $material->nombre }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-600">{{ number_format($material->stock_actual ?? 0, 2) }} <span class="text-xs text-gray-500">{{ $material->unidad_medida ?? 'unidades' }}</span></div>
                            </td>
                            <td class="px-6 py-4">
                                @if (Auth::user()->role === 'operario' || Auth::user()->role === 'administrador')
                                    <input type="number" 
                                           class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200"
                                           placeholder="Cantidad contada"
                                           data-material-id="{{ $material->id }}"
                                           data-stock-system="{{ $material->stock_actual ?? 0 }}"
                                           onchange="actualizarDiferencia(this)"
                                           step="0.01">
                                @else
                                    <span class="text-sm text-gray-500">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="diferencia-{{ $material->id }} text-sm font-semibold text-gray-900">-</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="status-{{ $material->id }} inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">Sin evaluar</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                    <p class="text-gray-500 text-lg font-medium">No hay materiales registrados</p>
                                    <p class="text-gray-400 text-sm mt-1">Comienza registrando materiales en el catálogo</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Action Buttons -->
    @if (Auth::user()->role === 'operario' || Auth::user()->role === 'administrador')
        <div class="flex items-center justify-end gap-4">
            <button class="inline-flex items-center px-6 py-3 bg-white border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition duration-200"
                    onclick="limpiarFormulario()">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Limpiar
            </button>
            <button id="btnGenerarAjustes"
                    class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-primary-600 to-primary-700 text-white font-medium rounded-lg hover:from-primary-700 hover:to-primary-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition duration-200 shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed"
                    onclick="generarAjustes()"
                    disabled>
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Generar Ajustes
            </button>
        </div>
    @else
        <div class="bg-blue-50 border-l-4 border-blue-500 p-5 rounded-lg">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
                <div class="text-sm text-blue-700">
                    <p class="font-medium">Acceso de solo lectura</p>
                    <p class="mt-1">Solo operarios pueden generar ajustes desde conteo físico.</p>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
const UMBRAL_CRITICO = 0.20; // 20%

function actualizarDiferencia(input) {
    const materialId = input.getAttribute('data-material-id');
    const stockSystem = parseFloat(input.getAttribute('data-stock-system'));
    const stockFisico = parseFloat(input.value) || 0;
    const diferencia = stockFisico - stockSystem;

    const spanDiferencia = document.querySelector(`.diferencia-${materialId}`);
    const spanStatus = document.querySelector(`.status-${materialId}`);

    // Mostrar diferencia formateada
    if (input.value === '') {
        spanDiferencia.textContent = '-';
    } else {
        spanDiferencia.textContent = (diferencia > 0 ? '+' : '') + diferencia.toFixed(2);
    }

    // Determinar estado con badges mejorados
    if (input.value === '') {
        spanStatus.className = `status-${materialId} inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700`;
        spanStatus.textContent = 'Sin evaluar';
    } else if (diferencia === 0) {
        spanStatus.className = `status-${materialId} inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800`;
        spanStatus.innerHTML = '<svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>Correcto';
    } else if (Math.abs(diferencia) / stockSystem > UMBRAL_CRITICO) {
        spanStatus.className = `status-${materialId} inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800`;
        spanStatus.innerHTML = '<svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>Crítico';
    } else {
        spanStatus.className = `status-${materialId} inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800`;
        spanStatus.innerHTML = '<svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>Advertencia';
    }

    actualizarResumen();
}

function actualizarResumen() {
    const inputs = document.querySelectorAll('input[data-material-id]');
    let diferenciasCount = 0;
    let diferenciasAlertaCount = 0;
    let sinDiferenciaCount = 0;

    inputs.forEach(input => {
        if (input.value === '') return;
        
        const stockSystem = parseFloat(input.getAttribute('data-stock-system'));
        const stockFisico = parseFloat(input.value) || 0;
        const diferencia = stockFisico - stockSystem;

        if (diferencia === 0) {
            sinDiferenciaCount++;
        } else {
            diferenciasCount++;
            if (Math.abs(diferencia) / stockSystem > UMBRAL_CRITICO) {
                diferenciasAlertaCount++;
            }
        }
    });

    document.getElementById('totalDiferencias').textContent = diferenciasCount;
    document.getElementById('diferenciasAlerta').textContent = diferenciasAlertaCount;
    document.getElementById('sinDiferencia').textContent = sinDiferenciaCount;

    // Habilitar botón si hay diferencias
    const btnGenerarAjustes = document.getElementById('btnGenerarAjustes');
    if (btnGenerarAjustes) {
        btnGenerarAjustes.disabled = diferenciasCount === 0;
    }
}

function generarAjustes() {
    const inputs = document.querySelectorAll('input[data-material-id]');
    const ajustes = [];

    inputs.forEach(input => {
        if (input.value === '') return;
        
        const materialId = input.getAttribute('data-material-id');
        const stockSystem = parseFloat(input.getAttribute('data-stock-system'));
        const stockFisico = parseFloat(input.value) || 0;

        if (stockFisico !== stockSystem) {
            ajustes.push({
                material_id: parseInt(materialId),
                cantidad_sistema: stockSystem,
                cantidad_fisica: stockFisico
            });
        }
    });

    if (ajustes.length === 0) {
        alert('No hay diferencias para generar ajustes');
        return;
    }

    // Enviar al servidor
    fetch('{{ route("conteo.guardar") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
        },
        body: JSON.stringify({ ajustes: ajustes })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            limpiarFormulario();
            // Redirigir a ajustes después de 2 segundos
            setTimeout(() => {
                window.location.href = '{{ route("ajustes.index") }}';
            }, 2000);
        } else {
            alert(data.message || 'Error al generar ajustes');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al procesar la solicitud');
    });
}

function limpiarFormulario() {
    const inputs = document.querySelectorAll('input[data-material-id]');
    inputs.forEach(input => {
        input.value = '';
        actualizarDiferencia(input);
    });
    actualizarResumen();
}
</script>
@endpush
