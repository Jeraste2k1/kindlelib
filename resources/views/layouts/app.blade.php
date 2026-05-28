{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} — @yield('title', 'Bibliothèque Kindle')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans text-gray-800 bg-gray-50">

{{-- Navigation --}}
<nav class="bg-white border-b border-gray-200 shadow-sm">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            {{-- Logo --}}
            <a href="{{ route('books.index') }}" class="flex items-center gap-2 text-lg font-bold text-indigo-600">
                📚 KindleLib
            </a>

            {{-- Nav links --}}
            <div class="items-center hidden gap-6 text-sm font-medium md:flex">
                <a href="{{ route('books.index') }}"
                   class="text-gray-600 hover:text-indigo-600 transition
                          @if(request()->routeIs('books.*')) text-indigo-600 @endif">
                    Catalogue
                </a>

                @auth
                    <a href="{{ route('loans.index') }}"
                       class="text-gray-600 transition hover:text-indigo-600">
                        Mes emprunts
                        @if(auth()->user()->active_loan_count > 0)
                            <span class="ml-1 bg-indigo-100 text-indigo-700 text-xs px-2 py-0.5 rounded-full">
                                {{ auth()->user()->active_loan_count }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('books.create') }}"
                       class="bg-indigo-600 text-white px-4 py-1.5 rounded-lg
                              hover:bg-indigo-700 transition text-sm">
                        + Ajouter un livre
                    </a>

                    {{-- Avatar + déconnexion --}}
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open"
                                class="flex items-center gap-2 text-gray-600 hover:text-gray-800">
                            <div class="flex items-center justify-center w-8 h-8 text-sm font-semibold text-indigo-700 bg-indigo-200 rounded-full">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            {{ auth()->user()->name }}
                        </button>
                        <div x-show="open" x-cloak
                             class="absolute right-0 z-50 py-1 mt-2 bg-white border border-gray-100 shadow-lg w-44 rounded-xl">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full px-4 py-2 text-sm text-left text-gray-700 hover:bg-gray-50">
                                    Se déconnecter
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                       class="text-gray-600 transition hover:text-indigo-600">Connexion</a>
                    <a href="{{ route('register') }}"
                       class="bg-indigo-600 text-white px-4 py-1.5 rounded-lg hover:bg-indigo-700 transition">
                        S'inscrire
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

{{-- Flash messages --}}
@if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
         class="px-4 mx-auto mt-4 max-w-7xl">
        <div class="flex items-center justify-between px-4 py-3 text-green-800 border border-green-200 bg-green-50 rounded-xl">
            <span>✅ {{ session('success') }}</span>
            <button @click="show = false" class="text-green-600 hover:text-green-800">✕</button>
        </div>
    </div>
@endif

@if(session('error'))
    <div class="px-4 mx-auto mt-4 max-w-7xl">
        <div class="px-4 py-3 text-red-800 border border-red-200 bg-red-50 rounded-xl">
            ⚠️ {{ session('error') }}
        </div>
    </div>
@endif

{{-- Contenu principal --}}
<main class="px-4 py-8 mx-auto max-w-7xl sm:px-6 lg:px-8">
    @yield('content')
</main>

{{-- Footer --}}
<footer class="py-6 mt-12 text-sm text-center text-gray-400 border-t">
    KindleLib © {{ date('Y') }} — Tous les livres sont accessibles après connexion
</footer>

{{-- Alpine.js (inclus via Breeze) --}}
@stack('scripts')
</body>
</html>
