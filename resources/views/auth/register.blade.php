<x-guest-layout>

    <div style="text-align:center; margin-bottom:25px;">
        <h1 style="font-size:28px; font-weight:bold; color:#1f2937; margin-bottom:5px;">
            📚 Biblioteka sistem
        </h1>
        <p style="color:#6b7280;">
            Kreirajte novi račun
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Ime -->
        <div>
            <x-input-label for="name" value="Ime i prezime" />
            <x-text-input 
                id="name" 
                class="block mt-1 w-full" 
                type="text" 
                name="name" 
                :value="old('name')" 
                required 
                autofocus 
                autocomplete="name" 
            />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="mt-4">
            <x-input-label for="email" value="Email adresa" />
            <x-text-input 
                id="email" 
                class="block mt-1 w-full" 
                type="email" 
                name="email" 
                :value="old('email')" 
                required 
                autocomplete="username" 
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Lozinka -->
        <div class="mt-4">
            <x-input-label for="password" value="Lozinka" />

            <x-text-input 
                id="password" 
                class="block mt-1 w-full"
                type="password"
                name="password"
                required 
                autocomplete="new-password" 
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Potvrda lozinke -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Potvrdi lozinku" />

            <x-text-input 
                id="password_confirmation" 
                class="block mt-1 w-full"
                type="password"
                name="password_confirmation" 
                required 
                autocomplete="new-password" 
            />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Dugmad -->
        <div class="flex items-center justify-between mt-4">

            <a href="{{ route('login') }}" class="underline text-sm text-gray-600 hover:text-gray-900">
                Već imate račun? Prijavite se
            </a>

            <x-primary-button>
                Registracija
            </x-primary-button>

        </div>

    </form>

</x-guest-layout>