<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        Ingresa el código de verificación de 6 dígitos que enviamos a <strong>{{ $maskedEmail }}</strong>.
        Tiene vigencia de 10 minutos.
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if (session('warning'))
        <div class="mb-4 rounded-md bg-amber-50 border border-amber-300 p-3 text-sm text-amber-800">
            {{ session('warning') }}
        </div>
    @endif

    <form method="POST" action="{{ route('verify-code.submit') }}">
        @csrf

        <div>
            <x-input-label for="code" :value="__('Código de verificación (6 dígitos)')" />
            <x-text-input
                id="code"
                class="block mt-1 w-full text-center tracking-widest text-lg"
                type="text"
                name="code"
                inputmode="numeric"
                maxlength="6"
                pattern="[0-9]{6}"
                placeholder="000000"
                required
                autofocus
            />
            <x-input-error :messages="$errors->get('code')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-6">
            <a href="{{ route('login') }}" class="underline text-sm text-gray-600 hover:text-gray-900">
                Volver al login
            </a>
            <x-primary-button>
                Verificar e Ingresar
            </x-primary-button>
        </div>
    </form>

    <form method="POST" action="{{ route('verify-code.resend') }}" class="mt-4 pt-4 border-t border-gray-200 text-center">
        @csrf
        <button type="submit" class="underline text-sm text-indigo-600 hover:text-indigo-800">
            Reenviar código
        </button>
    </form>
</x-guest-layout>
