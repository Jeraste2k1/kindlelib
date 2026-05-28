{{-- resources/views/auth/login.blade.php --}}
<x-guest-layout>

    {{-- Titre --}}
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-gray-900">📚 KindleLib</h1>
        <p class="mt-1 text-sm text-gray-500">Connectez-vous à votre compte</p>
    </div>

    {{-- Session Status --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div>
            <x-input-label for="email" value="Adresse email" />
            <x-text-input id="email"
                          class="block w-full mt-1"
                          type="email"
                          name="email"
                          :value="old('email')"
                          required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Mot de passe --}}
        <div class="mt-4">
            <x-input-label for="password" value="Mot de passe" />
            <x-text-input id="password"
                          class="block w-full mt-1"
                          type="password"
                          name="password"
                          required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Se souvenir de moi --}}
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                       class="text-indigo-600 border-gray-300 rounded shadow-sm focus:ring-indigo-500"
                       name="remember">
                <span class="text-sm text-gray-600 ms-2">Se souvenir de moi</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-4">

            {{-- Mot de passe oublié --}}
            @if (Route::has('password.request'))
                <a class="text-sm text-gray-500 transition hover:text-indigo-600"
                   href="{{ route('password.request') }}">
                    Mot de passe oublié ?
                </a>
            @endif

            <x-primary-button>
                Se connecter
            </x-primary-button>
        </div>

        {{-- ✅ Lien vers Register --}}
        <div class="pt-5 mt-6 text-center border-t border-gray-100">
            <p class="text-sm text-gray-500">
                Pas encore de compte ?
                <a href="{{ route('register') }}"
                   class="font-medium text-indigo-600 transition hover:text-indigo-800 hover:underline">
                    Créer un compte gratuitement
                </a>
            </p>
        </div>
    </form>

</x-guest-layout>
