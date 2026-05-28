{{-- resources/views/books/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Modifier : ' . $book->title)

@section('content')
<div class="max-w-3xl mx-auto">
    <nav class="mb-6 text-sm text-gray-500">
        <a href="{{ route('books.index') }}" class="hover:text-indigo-600">Catalogue</a>
        <span class="mx-2">/</span>
        <span class="text-gray-800">Modifier le livre</span>
    </nav>

    <div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-2xl"
         x-data="{
            coverPreview: '{{ $book->cover_image ? Storage::url($book->cover_image) : null }}',
            handleFile(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (e) => { this.coverPreview = e.target.result };
                    reader.readAsDataURL(file);
                }
            }
         }">

        <div class="p-8 border-b border-gray-50 bg-gray-50/50">
            <h1 class="text-2xl font-bold text-gray-900">Modifier l'ouvrage</h1>
            <p class="text-sm text-gray-500">Mise à jour des informations de : <strong>{{ $book->title }}</strong></p>
        </div>

        <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf
            @method('PUT') {{-- Indispensable pour la mise à jour --}}

            <div class="grid gap-6 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="block mb-1 text-sm font-medium text-gray-700">Titre</label>
                    <input type="text" name="title" value="{{ old('title', $book->title) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">Auteur</label>
                    <input type="text" name="author" value="{{ old('author', $book->author) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">Genre</label>
                    <select name="genre" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500">
                        @foreach(App\Enums\BookGenre::cases() as $genre)
                            <option value="{{ $genre->value }}" @selected(old('genre', $book->genre) == $genre->value)>
                                {{ $genre->emoji() }} {{ $genre->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block mb-1 text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500">{{ old('description', $book->description) }}</textarea>
                </div>

                {{-- Preview de la couverture actuelle --}}
                <div class="md:col-span-2">
                    <label class="block mb-3 text-sm font-medium text-gray-700">Changer la couverture</label>
                    <div class="flex items-start gap-6">
                        <label class="relative flex flex-col items-center justify-center flex-1 w-full h-32 transition border-2 border-gray-300 border-dashed cursor-pointer rounded-2xl hover:bg-gray-50">
                            <span class="mb-1 text-2xl">📸</span>
                            <p class="text-xs text-gray-500">Modifier l'image</p>
                            <input type="file" name="cover_image" class="hidden" @change="handleFile">
                        </label>
                        <div class="w-24 h-32 overflow-hidden bg-gray-100 border border-gray-200 rounded-lg">
                            <template x-if="coverPreview">
                                <img :src="coverPreview" class="object-cover w-full h-full">
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100">
                <a href="{{ route('books.show', $book) }}" class="px-6 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 rounded-xl">
                    Annuler
                </a>
                <button type="submit" class="bg-indigo-600 text-white px-8 py-2.5 rounded-xl hover:bg-indigo-700 font-bold shadow-sm">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
