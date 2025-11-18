<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Registrar Movimiento de Material') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-100 text-red-700 border border-red-400 rounded">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('operario.movimientos.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="tipo_movimiento" value="entrada">
                        <div class="mb-4">
                            <label for="material_id" class="block text-gray-700 text-sm font-bold mb-2">{{ __('Tipo de Material') }}</label>
                            <select name="material_id" id="material_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                @foreach ($materiales as $material)
                                    <option value="{{ $material->id }}">{{ $material->tipo_material }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="calidad" class="block text-gray-700 text-sm font-bold mb-2">{{ __('Calidad') }}</label>
                            <select name="calidad" id="calidad" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="peso" class="block text-gray-700 text-sm font-bold mb-2">{{ __('Peso (kg)') }}</label>
                            <input type="number" step="0.01" name="peso" id="peso" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        </div>
                        <div class="mb-4">
                            <label for="proveedor_id" class="block text-gray-700 text-sm font-bold mb-2">{{ __('Proveedor') }}</label>
                            <select name="proveedor_id" id="proveedor_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                @foreach ($proveedores as $proveedor)
                                    <option value="{{ $proveedor->id }}">{{ $proveedor->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="fecha" class="block text-gray-700 text-sm font-bold mb-2">{{ __('Fecha') }}</label>
                            <input type="date" name="fecha" id="fecha" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        </div>
                        <div class="mb-4">
                            <label for="observaciones" class="block text-gray-700 text-sm font-bold mb-2">{{ __('Observaciones') }}</label>
                            <textarea name="observaciones" id="observaciones" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
                        </div>
                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                {{ __('Registrar Movimiento') }}
                            </button>
                            <a href="{{ route('operario.dashboard') }}" class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
                                {{ __('Cancelar') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
