<form method="post" action="{{ route('password.update') }}" class="space-y-6">
    @csrf
    @method('put')

    <div class="space-y-2">
        <div>
            <label for="update_password_current_password" class="block text-sm font-semibold text-gray-700 mb-1">
                {{ __('Contraseña Actual') }} <span class="text-red-500">*</span>
            </label>
            <input type="password"
                   id="update_password_current_password"
                   name="current_password"
                   required
                   autocomplete="current-password"
                   class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 @error('current_password', 'updatePassword') border-red-500 @enderror"
                   placeholder="{{ __('Ingresa tu contraseña actual') }}">
            @error('current_password', 'updatePassword')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="update_password_password" class="block text-sm font-semibold text-gray-700 mb-1 mt-4">
                {{ __('Nueva Contraseña') }} <span class="text-red-500">*</span>
            </label>
            <input type="password"
                   id="update_password_password"
                   name="password"
                   required
                   autocomplete="new-password"
                   class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 @error('password', 'updatePassword') border-red-500 @enderror"
                   placeholder="{{ __('Ingresa tu nueva contraseña') }}">
            @error('password', 'updatePassword')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1 mt-4">
                {{ __('Confirmar Contraseña') }} <span class="text-red-500">*</span>
            </label>
            <input type="password"
                   id="update_password_password_confirmation"
                   name="password_confirmation"
                   required
                   autocomplete="new-password"
                   class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200"
                   placeholder="{{ __('Confirma tu nueva contraseña') }}">
        </div>
    </div>

    <div class="flex items-center gap-4 pt-2">
        <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-primary-600 to-primary-700 text-white font-medium rounded-lg shadow-md hover:from-primary-700 hover:to-primary-800 transition duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
            {{ __('Guardar Cambios') }}
        </button>

        @if (session('status') === 'password-updated')
            <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)">
                <p class="text-sm font-medium text-green-600">
                    {{ __('Contraseña actualizada correctamente.') }}
                </p>
            </div>
        @endif
    </div>
</form>
