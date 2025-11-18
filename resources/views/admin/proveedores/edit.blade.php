@extends('layouts.admin')

@section('title', 'Editar Proveedor')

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
                    <a href="{{ route('admin.proveedores.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-primary-600 md:ml-2">Proveedores</a>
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
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Editar Proveedor</h1>
        <p class="text-gray-600">Actualiza la información del proveedor: <span class="font-semibold text-primary-600">{{ $proveedor->nombre }}</span></p>
    </div>

    <!-- Formulario -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-6 py-4">
            <h2 class="text-xl font-semibold text-white">Información del Proveedor</h2>
        </div>

        <form action="{{ route('admin.proveedores.update', $proveedor) }}" method="POST" class="p-6 space-y-7">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h3 class="text-sm font-medium text-red-800">Por favor, corrige los siguientes errores:</h3>
                            <div class="mt-2 text-sm text-red-700">
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Primera fila: Nombre y RUC -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-7">
                <!-- Nombre -->
                <div>
                    <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nombre o Razón Social <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           id="nombre"
                           name="nombre"
                           value="{{ old('nombre', $proveedor->nombre) }}"
                           required
                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 @error('nombre') border-red-500 @enderror"
                           placeholder="Ingrese el nombre o razón social">
                    @error('nombre')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- RUC -->
                <div>
                    <label for="ruc" class="block text-sm font-semibold text-gray-700 mb-2">
                        RUC <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           id="ruc"
                           name="ruc"
                           value="{{ old('ruc', $proveedor->ruc) }}"
                           required
                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 @error('ruc') border-red-500 @enderror"
                           placeholder="Ingrese el RUC">
                    @error('ruc')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Segunda fila: Dirección y Contacto -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-7">
                <!-- Dirección -->
                <div>
                    <label for="direccion" class="block text-sm font-semibold text-gray-700 mb-2">
                        Dirección
                    </label>
                    <input type="text"
                           id="direccion"
                           name="direccion"
                           value="{{ old('direccion', $proveedor->direccion) }}"
                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 @error('direccion') border-red-500 @enderror"
                           placeholder="Ingrese la dirección">
                    @error('direccion')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Celular -->
                <div>
                    <label for="celular" class="block text-sm font-semibold text-gray-700 mb-2">
                        Teléfono / Celular
                    </label>
                    <input type="text"
                           id="celular"
                           name="celular"
                           value="{{ old('celular', $proveedor->celular) }}"
                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 @error('celular') border-red-500 @enderror"
                           placeholder="Ingrese el número de contacto">
                    @error('celular')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Tercera fila: Correo -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-7">
                <!-- Correo -->
                <div>
                                <label for="correo" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Correo Electrónico
                                </label>
                                <input type="email"
                                       id="correo"
                                       name="correo"
                                       value="{{ old('correo', $proveedor->correo) }}"
                                       class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 @error('correo') border-red-500 @enderror"
                                       placeholder="correo@ejemplo.com">
                                @error('correo')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                </div>
            </div>
            <br>
            <!-- Botones de acción -->
            <div class="flex items-center justify-end gap-4 pt-7 border-t border-gray-200">
                <a href="{{ route('admin.proveedores.index') }}"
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
                    Actualizar Proveedor
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
