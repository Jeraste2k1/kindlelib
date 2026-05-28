{{-- resources/views/books/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Catalogue')

@section('content')
<div class="space-y-6">

    {{-- En-tête + filtres --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Catalogue</h1>
            <p class="mt-1 text-sm text-gray-500">{{ $books->total() }} livre(s) disponibles</p>
        </div>

        {{-- Formulaire de recherche/filtre --}}
        <form method="GET" action="{{ route('books.index') }}"
              class="flex flex-wrap items-center gap-2">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Titre, auteur..."
                   class="w-48 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <select name="genre"
                    class="py-2 text-sm border border-gray-300 rounded-lg  focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">Tous les genres</option>
                @foreach(['roman','science-fiction','policier','biographie','technique','autre'] as $genre)
                    <option value="{{ $genre }}"
                            @selected(request('genre') === $genre)>
                        {{ ucfirst($genre) }}
                    </option>
                @endforeach
            </select>
            <label class="flex items-center gap-1.5 text-sm text-gray-600 cursor-pointer">
                <input type="checkbox" name="dispo" value="1"
                       @checked(request('dispo'))
                       class="text-indigo-600 rounded">
                Disponible seulement
            </label>
            <button type="submit"
                    class="px-4 py-2 text-sm text-white transition bg-indigo-600 rounded-lg hover:bg-indigo-700">
                Filtrer
            </button>
            @if(request()->hasAny(['search','genre','dispo']))
                <a href="{{ route('books.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700">✕ Réinitialiser</a>
            @endif
        </form>
    </div>

    {{-- Grille de livres --}}
    @if($books->isEmpty())
        <div class="py-20 text-center text-gray-400">
            <div class="mb-4 text-5xl">📚</div>
            <p class="text-lg">Aucun livre trouvé</p>
        </div>
    @else
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6">
            @foreach($books as $book)
                <x-book-card :book="$book" />
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $books->links() }}
        </div>
    @endif

</div>
@endsection
