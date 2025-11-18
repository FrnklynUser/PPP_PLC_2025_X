<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Movimiento') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('supervisor.movimientos.update', $movimiento) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Display Material and Type (non-editable) --}}
                        <div class="mb-4 p-4 bg-gray-100 rounded-lg">
                            <p><strong>Material:</strong> {{ $movimiento->material->tipo_material ?? 'N/A' }}</p>
                            <p><strong>Tipo de Movimiento:</strong> {{ Str::ucfirst($movimiento->tipo_movimiento) }}</p>
                            <p><strong>Registrado por:</strong> {{ $movimiento->user->name ?? 'N/A' }}</p>
                        </div>

                        <div class="mb-4">
                            <label for="cantidad" class="block text-gray-700 text-sm font-bold mb-2">{{ __('Cantidad') }}</label>
                            <input type="number" name="cantidad" id="cantidad" value="{{ old('cantidad', $movimiento->cantidad) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                            @error('cantidad')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="fecha_movimiento" class="block text-gray-700 text-sm font-bold mb-2">{{ __('Fecha') }}</label>
                            <input type="datetime-local" name="fecha_movimiento" id="fecha_movimiento" value="{{ old('fecha_movimiento', \Carbon\Carbon::parse($movimiento->fecha_movimiento)->format('Y-m-d\TH:i')) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                            @error('fecha_movimiento')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="mb-4">
                            <label for="calidad" class="block text-gray-700 text-sm font-bold mb-2">{{ __('Calidad') }}</label>
                            <input type="text" name="calidad" id="calidad" value="{{ old('calidad', $movimiento->calidad) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            @error('calidad')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="descripcion" class="block text-gray-700 text-sm font-bold mb-2">{{ __('Descripci\u00f3n') }}</label>
                            <textarea name="descripcion" id="descripcion" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('descripcion', $movimiento->descripcion) }}</textarea>
                            @error('descripcion')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                {{ __('Actualizar Movimiento') }}
                            </button>
                            <a href="{{ route('supervisor.movimientos.index') }}" class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
                                {{ __('Cancelar') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
