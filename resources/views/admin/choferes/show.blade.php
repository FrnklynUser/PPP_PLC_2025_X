@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen p-4 sm:p-8">
    <div class="max-w-2xl mx-auto">
        <div class="mb-8 flex justify-between items-center">
            <h1 class="text-3xl font-bold text-gray-900">{{ $chofer->nombre }} {{ $chofer->apellidos }}</h1>
            <div class="flex gap-2">
                <a href="{{ route('choferes.edit', $chofer) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Editar</a>
                <a href="{{ route('choferes.index') }}" class="px-4 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500">Volver</a>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">DNI</label>
                    <p class="mt-1 text-gray-900">{{ $chofer->dni }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Licencia</label>
                    <p class="mt-1 text-gray-900">{{ $chofer->licencia }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Dirección</label>
                    <p class="mt-1 text-gray-900">{{ $chofer->direccion ?? 'No registrada' }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Celular</label>
                    <p class="mt-1 text-gray-900">{{ $chofer->celular ?? 'No registrado' }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Nextel</label>
                    <p class="mt-1 text-gray-900">{{ $chofer->nextel ?? 'No registrado' }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Empresa de Transporte</label>
                    <p class="mt-1 text-gray-900">{{ $chofer->empresaTransporte->nombre_razon_social ?? 'No asignada' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
