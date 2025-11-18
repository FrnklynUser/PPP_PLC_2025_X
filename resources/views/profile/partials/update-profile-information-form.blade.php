<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Perfil de Usuario') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Actualiza la información de tu cuenta y dirección de correo electrónico.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-7">
        @csrf
        @method('patch')

        <!-- First Row: Name and Email -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-7">
            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                    {{ __('Nombre') }} <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $user->name) }}"
                       required
                       autofocus
                       autocomplete="name"
                       class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 @error('name') border-red-500 @enderror"
                       placeholder="{{ __('Nombre Completo') }}">
                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Correo -->
            <div>
                <label for="correo" class="block text-sm font-semibold text-gray-700 mb-2">
                    {{ __('Correo') }} <span class="text-red-500">*</span>
                </label>
                <input type="email"
                       id="correo"
                       name="correo"
                       value="{{ old('correo', $user->correo) }}"
                       required
                       autocomplete="username"
                       class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 @error('correo') border-red-500 @enderror"
                       placeholder="{{ __('Correo') }}">
                @error('correo')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="mt-2">
                        <p class="text-sm text-gray-800">
                            {{ __('Your email address is unverified.') }}
                            <button form="send-verification" class="text-primary-600 hover:text-primary-800 text-sm font-medium transition-colors">
                                {{ __('Click here to re-send the verification email.') }}
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 text-sm font-medium text-green-600">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Second Row: DNI and Phone -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-7">
            <!-- DNI -->
            <div>
                <label for="dni" class="block text-sm font-semibold text-gray-700 mb-2">
                    {{ __('DNI') }}
                </label>
                <input type="text"
                       id="dni"
                       name="dni"
                       value="{{ old('dni', $user->dni) }}"
                       class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 @error('dni') border-red-500 @enderror"
                       placeholder="{{ __('DNI Número') }}">
                @error('dni')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Phone -->
            <div>
                <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                    {{ __('Número de Celular') }}
                </label>
                <input type="text"
                       id="phone"
                       name="phone"
                       value="{{ old('phone', $user->phone) }}"
                       class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 @error('phone') border-red-500 @enderror"
                       placeholder="{{ __('Ingrese Número') }}">
                @error('phone')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
        <br>
        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-primary-600 to-primary-700 text-white font-medium rounded-lg shadow-md hover:from-primary-700 hover:to-primary-800 transition duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                {{ __('Guardar Cambios') }}
            </button>

            @if (session('status') === 'profile-updated')
                <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)">
                    <p class="text-sm font-medium text-green-600">
                        {{ __('Perfil actualizado exitosamente.') }}
                    </p>
                </div>
            @endif
        </div>
    </form>
</section>
