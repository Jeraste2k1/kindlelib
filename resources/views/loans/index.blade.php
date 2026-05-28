{{-- resources/views/loans/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Mes emprunts')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Mes emprunts</h1>

    @forelse($loans as $book)
        <div class="flex items-center gap-5 p-5 bg-white border border-gray-100 shadow-sm rounded-2xl">
            <div class="text-4xl">📖</div>
            <div class="flex-1 min-w-0">
                <h2 class="font-semibold text-gray-900 truncate">{{ $book->title }}</h2>
                <p class="text-sm text-gray-500">{{ $book->author }}</p>
                <div class="flex gap-3 mt-2 text-xs text-gray-500">
                    <span>Emprunté le {{ $book->pivot->loaned_at->format('d/m/Y') }}</span>
                    @if($book->pivot->due_at)
                        <span>· Retour prévu le {{ $book->pivot->due_at->format('d/m/Y') }}</span>
                    @endif
                </div>
            </div>

            {{-- Statut --}}
            <span @class([
                'text-xs font-medium px-3 py-1.5 rounded-full',
                'bg-blue-100 text-blue-800'   => $book->pivot->status === 'en_cours',
                'bg-green-100 text-green-800' => $book->pivot->status === 'retourné',
                'bg-red-100 text-red-800'     => $book->pivot->status === 'en_retard',
            ])>
                {{ ucfirst(str_replace('_', ' ', $book->pivot->status)) }}
            </span>

            {{-- Bouton retour --}}
            @if($book->pivot->status === 'en_cours')
                <form method="POST"
                      action="{{ route('loans.return', $book->pivot->id) }}"
                      onsubmit="return confirm('Confirmer le retour de « {{ $book->title }} » ?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white transition bg-emerald-600 rounded-xl hover:bg-emerald-700">
                        ↩️ Retourner
                    </button>
                </form>
            @endif
        </div>
    @empty
        <div class="py-16 text-center text-gray-400">
            <div class="mb-3 text-5xl">📭</div>
            <p>Vous n'avez aucun emprunt en cours.</p>
            <a href="{{ route('books.index') }}"
               class="inline-block mt-4 text-sm text-indigo-600 hover:underline">
                Parcourir le catalogue →
            </a>
        </div>
    @endforelse

    {{ $loans->links() }}
</div>
@endsection
