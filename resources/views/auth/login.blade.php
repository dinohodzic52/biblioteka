<x-guest-layout>
    <div style="text-align:center; margin-bottom:25px;">
        <h1 style="font-size:28px; font-weight:bold; color:#1f2937; margin-bottom:5px;">
            📚 Biblioteka sistem
        </h1>
        <p style="color:#6b7280;">
            Prijavite se za pristup aplikaciji
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" value="Email adresa" />
            <x-text-input 
                id="email" 
                class="block mt-1 w-full" 
                type="email" 
                name="email" 
                :value="old('email')" 
                required 
                autofocus 
                autocomplete="username" 
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Lozinka" />

            <x-text-input 
                id="password" 
                class="block mt-1 w-full"
                type="password"
                name="password"
                required 
                autocomplete="current-password" 
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input 
                    id="remember_me" 
                    type="checkbox" 
                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" 
                    name="remember"
                >
                <span class="ms-2 text-sm text-gray-600">Zapamti me</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-4">
            <a href="{{ route('register') }}" class="underline text-sm text-gray-600 hover:text-gray-900">
                Nemate račun? Registrujte se
            </a>

            <x-primary-button>
                Prijava
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>