{{-- resources/views/books/show.blade.php --}}
@extends('layouts.app')
@section('title', $book->title)

@section('content')
<div class="max-w-4xl mx-auto">

    {{-- Breadcrumb --}}
    <nav class="mb-6 text-sm text-gray-500">
        <a href="{{ route('books.index') }}" class="hover:text-indigo-600">Catalogue</a>
        <span class="mx-2">/</span>
        <span class="text-gray-800">{{ $book->title }}</span>
    </nav>

    <div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-2xl">
        <div class="grid gap-0 md:grid-cols-3">

            {{-- Couverture --}}
            <div class="flex items-center justify-center p-8 bg-gradient-to-br from-indigo-100 to-purple-100">
                @if($book->cover_image)
                    <img src="{{ Storage::url($book->cover_image) }}"
                         class="shadow-lg max-h-64 rounded-xl" alt="{{ $book->title }}">
                @else
                    <div class="text-8xl">📖</div>
                @endif
            </div>

            {{-- Détails --}}
            <div class="p-8 space-y-6 md:col-span-2">
                <div>
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">{{ $book->title }}</h1>
                            <p class="mt-1 text-lg text-gray-500">{{ $book->author }}</p>
                        </div>
                        {{-- Badge --}}
                        <span @class([
                            'text-sm font-medium px-3 py-1.5 rounded-full shrink-0',
                            'bg-green-100 text-green-800' => $book->is_available,
                            'bg-red-100 text-red-800'     => !$book->is_available,
                        ])>
                            {{ $book->availability_label }}
                        </span>
                    </div>

                    @if($book->description)
                        <p class="mt-4 leading-relaxed text-gray-600">{{ $book->description }}</p>
                    @endif
                </div>

                {{-- Métadonnées --}}
                <dl class="grid grid-cols-2 gap-3 text-sm">
                    <div class="p-3 rounded-lg bg-gray-50">
                        <dt class="text-gray-500">Genre</dt>
                        <dd class="font-medium capitalize">{{ $book->genre }}</dd>
                    </div>
                    @if($book->isbn)
                    <div class="p-3 rounded-lg bg-gray-50">
                        <dt class="text-gray-500">ISBN</dt>
                        <dd class="font-mono text-xs font-medium">{{ $book->isbn }}</dd>
                    </div>
                    @endif
                    <div class="p-3 rounded-lg bg-gray-50">
                        <dt class="text-gray-500">Exemplaires</dt>
                        <dd class="font-medium">{{ $book->stock }}</dd>
                    </div>
                </dl>

                {{-- Actions --}}
                @auth
                    <div class="flex flex-wrap gap-3">

                        @if($book->is_available)
                            {{-- Bouton Emprunter avec Modal Alpine.js --}}
                            <div x-data="{ modal: false }">
                                <button @click="modal = true"
                                        class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl
                                               hover:bg-indigo-700 transition font-medium">
                                    📥 Emprunter ce livre
                                </button>

                                {{-- Modal de confirmation --}}
                                <div x-show="modal" x-cloak
                                     class="fixed inset-0 z-50 flex items-center justify-center p-4"
                                     @keydown.escape.window="modal = false">

                                    {{-- Overlay --}}
                                    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"
                                         @click="modal = false"></div>

                                    {{-- Fenêtre --}}
                                    <div class="relative z-10 w-full max-w-md p-6 bg-white shadow-2xl rounded-2xl"
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0 scale-95"
                                         x-transition:enter-end="opacity-100 scale-100">

                                        <div class="mb-5 text-center">
                                            <div class="mb-3 text-4xl">📚</div>
                                            <h3 class="text-lg font-bold text-gray-900">
                                                Confirmer l'emprunt
                                            </h3>
                                            <p class="mt-2 text-sm text-gray-500">
                                                Vous allez emprunter <strong>{{ $book->title }}</strong>
                                                pour une durée de <strong>14 jours</strong>.
                                            </p>
                                            <p class="mt-1 text-sm font-medium text-indigo-600">
                                                Retour prévu : {{ now()->addDays(14)->format('d/m/Y') }}
                                            </p>
                                        </div>

                                        <div class="flex gap-3">
                                            <button @click="modal = false"
                                                    type="button"
                                                    class="flex-1 py-2 text-sm text-gray-700 transition border border-gray-300 rounded-xl hover:bg-gray-50">
                                                Annuler
                                            </button>
                                            <form method="POST"
                                                  action="{{ route('loans.store', $book) }}"
                                                  class="flex-1">
                                                @csrf
                                                <button type="submit"
                                                        class="w-full py-2 text-sm font-medium text-white transition bg-indigo-600 rounded-xl hover:bg-indigo-700">
                                                    Confirmer l'emprunt
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <button disabled
                                    class="bg-gray-200 text-gray-400 px-6 py-2.5 rounded-xl cursor-not-allowed">
                                Indisponible
                            </button>
                        @endif

                        <a href="{{ route('books.edit', $book) }}"
                           class="border border-gray-300 text-gray-700 px-4 py-2.5 rounded-xl
                                  hover:bg-gray-50 transition text-sm">
                            ✏️ Modifier
                        </a>

                        {{-- Bouton supprimer avec confirm() JS natif --}}
                        <form method="POST"
                              action="{{ route('books.destroy', $book) }}"
                              onsubmit="return confirm('Supprimer ce livre définitivement ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="border border-red-200 text-red-600 px-4 py-2.5 rounded-xl
                                           hover:bg-red-50 transition text-sm">
                                🗑️ Supprimer
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-block bg-indigo-600 text-white px-6 py-2.5 rounded-xl
                              hover:bg-indigo-700 transition font-medium">
                        🔒 Connectez-vous pour emprunter
                    </a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
