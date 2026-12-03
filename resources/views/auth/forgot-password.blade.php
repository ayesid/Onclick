<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        ¿Olvidaste tu contraseña? Ingresa tu correo electrónico registrado y te enviaremos un código de 6 dígitos para restablecerla.
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Correo electrónico')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 mt-6">
            <a href="{{ route('login') }}" class="underline text-sm text-center sm:text-left text-gray-600 hover:text-gray-900">
                Volver al login
            </a>

            <x-primary-button class="w-full sm:w-auto justify-center">
                Enviar código
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
