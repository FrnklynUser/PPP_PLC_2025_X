<div x-data="{ open: false }" @keydown.window.escape="open = false" class="relative">
    <!-- Botón para abrir el modal -->
    <button
        type="button"
        @click="open = true"
        class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200"
    >
        {{ __('Eliminar Cuenta') }}
    </button>

    <!-- Fondo oscuro del modal -->
    <div 
        x-show="open" 
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 transition-opacity duration-300"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click.self="open = false"
    >
        <!-- Contenido del modal -->
        <div 
            x-show="open"
            class="bg-white rounded-xl shadow-xl max-w-md w-full p-6 transform transition-all"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        >
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                    <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <h3 class="mt-3 text-lg font-medium text-gray-900">
                    {{ __('¿Estás seguro de eliminar tu cuenta?') }}
                </h3>
                <div class="mt-2 text-sm text-gray-500">
                    <p>{{ __('Esta acción no se puede deshacer. Todos tus datos serán eliminados permanentemente.') }}</p>
                </div>
            </div>

            <form method="post" action="{{ route('profile.destroy') }}" class="mt-5">
                @csrf
                @method('delete')

                <div class="mt-4">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                        {{ __('Contraseña actual') }} <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('password', 'userDeletion') border-red-500 @enderror"
                        placeholder="{{ __('Ingresa tu contraseña') }}"
                    >
                    @error('password', 'userDeletion')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-5 sm:mt-6 flex justify-end space-x-3">
                    <button
                        type="button"
                        @click="open = false"
                        class="px-4 py-2.5 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors duration-200"
                    >
                        {{ __('Cancelar') }}
                    </button>
                    <button
                        type="submit"
                        class="px-4 py-2.5 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200"
                    >
                        {{ __('Sí, eliminar cuenta') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
