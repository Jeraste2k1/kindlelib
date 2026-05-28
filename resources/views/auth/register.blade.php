{{-- resources/views/auth/register.blade.php --}}
<x-guest-layout>

    {{-- Titre --}}
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-gray-900">📚 KindleLib</h1>
        <p class="mt-1 text-sm text-gray-500">Créez votre compte lecteur</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Nom --}}
        <div>
            <x-input-label for="name" value="Nom complet" />
            <x-text-input id="name"
                          class="block w-full mt-1"
                          type="text"
                          name="name"
                          :value="old('name')"
                          required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        {{-- Email --}}
        <div class="mt-4">
            <x-input-label for="email" value="Adresse email" />
            <x-text-input id="email"
                          class="block w-full mt-1"
                          type="email"
                          name="email"
                          :value="old('email')"
                          required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Mot de passe --}}
        <div class="mt-4">
            <x-input-label for="password" value="Mot de passe" />
            <x-text-input id="password"
                          class="block w-full mt-1"
                          type="password"
                          name="password"
                          required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Confirmation mot de passe --}}
        <div class="mt-4">
            <x-input-label for="password_confirmation"
                           value="Confirmer le mot de passe" />
            <x-text-input id="password_confirmation"
                          class="block w-full mt-1"
                          type="password"
                          name="password_confirmation"
                          required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6">
            <x-primary-button class="justify-center w-full py-3">
                Créer mon compte
            </x-primary-button>
        </div>

        {{-- ✅ Lien retour vers Login --}}
        <div class="pt-5 mt-2 text-center border-t border-gray-100">
            <p class="text-sm text-gray-500">
                Déjà un compte ?
                <a href="{{ route('login') }}"
                   class="font-medium text-indigo-600 transition hover:text-indigo-800 hover:underline">
                    Se connecter
                </a>
            </p>
        </div>
    </form>

</x-guest-layout>
