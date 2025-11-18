@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen p-4 sm:p-8">
    <div class="max-w-2xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Editar Empresa de Transporte</h1>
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
            <form method="POST" action="{{ route('empresas-transporte.update', $empresasTransporte) }}">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="nombre_razon_social" class="block text-sm font-medium text-gray-700">Nombre o Razón Social</label>
                    <input type="text" name="nombre_razon_social" id="nombre_razon_social" value="{{ old('nombre_razon_social', $empresasTransporte->nombre_razon_social) }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    @error('nombre_razon_social') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label for="ruc" class="block text-sm font-medium text-gray-700">RUC</label>
                    <input type="text" name="ruc" id="ruc" value="{{ old('ruc', $empresasTransporte->ruc) }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    @error('ruc') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label for="direccion" class="block text-sm font-medium text-gray-700">Dirección</label>
                    <input type="text" name="direccion" id="direccion" value="{{ old('direccion', $empresasTransporte->direccion) }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('direccion') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label for="celular" class="block text-sm font-medium text-gray-700">Celular</label>
                    <input type="text" name="celular" id="celular" value="{{ old('celular', $empresasTransporte->celular) }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('celular') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Actualizar</button>
                    <a href="{{ route('empresas-transporte.index') }}" class="px-6 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
