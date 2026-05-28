{{-- resources/views/components/book-card.blade.php --}}
@props(['book'])

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden
            hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group">

    {{-- Couverture --}}
    <div class="aspect-[3/4] bg-gradient-to-br from-indigo-100 to-purple-100 relative overflow-hidden">
        @if($book->cover_image)
            <img src="{{ Storage::url($book->cover_image) }}"
                 alt="{{ $book->title }}"
                 class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-105">
        @else
            <div class="flex items-center justify-center w-full h-full">
                <span class="text-6xl">📖</span>
            </div>
        @endif

        {{-- Badge disponibilité --}}
        <div class="absolute top-2 right-2">
            @if($book->is_available)
                <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-1 rounded-full">
                    Disponible
                </span>
            @else
                <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-1 rounded-full">
                    Indisponible
                </span>
            @endif
        </div>
    </div>

    {{-- Infos --}}
    <div class="p-4">
        <h3 class="font-semibold text-gray-900 truncate" title="{{ $book->title }}">
            {{ $book->title }}
        </h3>
        <p class="text-sm text-gray-500 mt-0.5">{{ $book->author }}</p>

        <div class="flex items-center justify-between gap-2 mt-3">
            <span class="bg-indigo-50 text-pink-700 text-xs px-2 py-0.5 rounded-full capitalize">
                {{ $book->genre }}
            </span>
            <a href="{{ route('books.show', $book) }}"
               class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                Voir →
            </a>
        </div>
    </div>
</div>
