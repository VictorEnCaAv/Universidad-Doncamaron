<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Información del Perfil') }}
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            {{ __("Actualiza la información de perfil y correo electrónico de tu cuenta.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Nombre')" />
            {{-- Usamos los nombres de columna de tu tabla Empleado --}}
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->nombre_empleado)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Correo Electrónico')" />
             {{-- Usamos los nombres de columna de tu tabla Empleado --}}
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->correo_empleado)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            {{-- Puedes borrar esta sección si no usas verificación de email --}}
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Tu dirección de correo no está verificada.') }}
                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Haz clic aquí para reenviar el correo de verificación.') }}
                        </button>
                    </p>
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('Se ha enviado un nuevo enlace de verificación a tu correo.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="mt-4">
            <x-input-label for="rfc_empleado" :value="__('RFC')" />
             {{-- Usamos los nombres de columna de tu tabla Empleado --}}
            <x-text-input id="rfc_empleado" name="rfc_empleado" type="text" class="mt-1 block w-full" :value="old('rfc_empleado', $user->rfc_empleado)" autocomplete="rfc" />
            <x-input-error class="mt-2" :messages="$errors->get('rfc_empleado')" />
        </div>

        <div class="mt-4">
            <x-input-label for="celular_empleado" :value="__('Celular')" />
             {{-- Usamos los nombres de columna de tu tabla Empleado --}}
            <x-text-input id="celular_empleado" name="celular_empleado" type="tel" class="mt-1 block w-full" :value="old('celular_empleado', $user->celular_empleado)" autocomplete="tel" />
            <x-input-error class="mt-2" :messages="$errors->get('celular_empleado')" />
        </div>


        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Guardar') }}</x-primary-button>

            {{-- Mensaje de éxito --}}
            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Guardado.') }}</p>
            @endif
        </div>
    </form>
</section>