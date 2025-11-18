@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen p-4 sm:p-8">
    <div class="max-w-2xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Editar Camión</h1>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                <ul class="list-disc list-inside text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow p-6">
            <form method="POST" action="{{ route('camiones.update', $camion) }}">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="placa" class="block text-sm font-medium text-gray-700">Placa</label>
                    <input type="text" name="placa" id="placa" value="{{ old('placa', $camion->placa) }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    @error('placa') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label for="marca" class="block text-sm font-medium text-gray-700">Marca</label>
                    <input type="text" name="marca" id="marca" value="{{ old('marca', $camion->marca) }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    @error('marca') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label for="modelo" class="block text-sm font-medium text-gray-700">Modelo</label>
                    <input type="text" name="modelo" id="modelo" value="{{ old('modelo', $camion->modelo) }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('modelo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label for="capacidad" class="block text-sm font-medium text-gray-700">Capacidad</label>
                    <input type="text" name="capacidad" id="capacidad" value="{{ old('capacidad', $camion->capacidad) }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('capacidad') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-6">
                    <label for="empresa_transporte_id" class="block text-sm font-medium text-gray-700">Empresa de Transporte</label>
                    <select name="empresa_transporte_id" id="empresa_transporte_id" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">Seleccione una empresa</option>
                        @foreach($empresas as $empresa)
                            <option value="{{ $empresa->id }}" {{ old('empresa_transporte_id', $camion->empresa_transporte_id) == $empresa->id ? 'selected' : '' }}>{{ $empresa->nombre_razon_social }}</option>
                        @endforeach
                    </select>
                    @error('empresa_transporte_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Actualizar</button>
                    <a href="{{ route('camiones.index') }}" class="px-6 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
