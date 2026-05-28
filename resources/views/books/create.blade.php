{{-- resources/views/books/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Ajouter un livre')

@section('content')
<div class="max-w-xl mx-auto">

    {{-- Breadcrumb --}}
    <nav class="mb-6 text-sm text-gray-500">
        <a href="{{ route('books.index') }}" class="hover:text-indigo-600">Catalogue</a>
        <span class="mx-2">/</span>
        <span class="text-gray-800">Ajouter un livre</span>
    </nav>

    {{-- Card --}}
    <div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-2xl">

        {{-- Header --}}
        <div class="px-8 py-5 border-b border-gray-100 bg-gradient-to-r from-indigo-50 to-purple-50">
            <h1 class="py-3 text-xl font-bold text-center text-gray-900">📚 Ajouter un livre</h1>
            <p class="mt-1 text-sm text-center text-gray-500">
                Remplissez les informations du nouveau livre
            </p>
        </div>

        {{-- Formulaire --}}
        <form method="POST"
              action="{{ route('books.store') }}"
              enctype="multipart/form-data"
              class="p-8 space-y-6">
            @csrf

            {{-- Titre --}}
            <div>
                <label for="title"
                       class="block mb-1.5 text-sm font-medium text-gray-700">
                    Titre <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="title"
                       name="title"
                       value="{{ old('title') }}"
                       placeholder="Ex : Le Petit Prince"
                       class="w-full px-4 py-2.5 text-sm border rounded-xl
                              focus:outline-none focus:ring-2 focus:ring-indigo-500
                              @error('title') border-red-400 bg-red-50 @else border-gray-300 @enderror">
                @error('title')
                    <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                        <span>⚠️</span> {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Auteur --}}
            <div >
                <label for="author"
                       class="block mb-1.5 text-sm font-medium text-gray-700">
                    Auteur <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="author"
                       name="author"
                       value="{{ old('author') }}"
                       placeholder="Ex : Antoine de Saint-Exupéry"
                       class="w-full px-4 py-2.5 text-sm border rounded-xl
                              focus:outline-none focus:ring-2 focus:ring-indigo-500
                              @error('author') border-red-400 bg-red-50 @else border-gray-300 @enderror">
                @error('author')
                    <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                        <span>⚠️</span> {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Ligne : Genre + ISBN --}}
            <div class="grid gap-5 md:grid-cols-2">

                {{-- Genre --}}
                <div>
                    <label for="genre"
                           class="block mb-1.5 text-sm font-medium text-gray-700">
                        Genre <span class="text-red-500">*</span>
                    </label>
                    <select id="genre"
                            name="genre"
                            class="w-full px-4 py-2.5 text-sm border rounded-xl
                                   focus:outline-none focus:ring-2 focus:ring-indigo-500
                                   @error('genre') border-red-400 bg-red-50 @else border-gray-300 @enderror">
                        <option value="">-- Choisir un genre --</option>
                        @foreach(\App\Enums\BookGenre::cases() as $genre)
                            <option value="{{ $genre->value }}"
                                    {{ old('genre') === $genre->value ? 'selected' : '' }}>
                                {{ $genre->emoji() }} {{ $genre->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('genre')
                        <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                            <span>⚠️</span> {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- ISBN --}}
                <div>
                    <label for="isbn"
                           class="block mb-1.5 text-sm font-medium text-gray-700">
                        ISBN
                        <span class="font-normal text-gray-400">(optionnel)</span>
                    </label>
                    <input type="text"
                           id="isbn"
                           name="isbn"
                           value="{{ old('isbn') }}"
                           placeholder="Ex : 9782070612758"
                           maxlength="13"
                           class="w-full px-4 py-2.5 text-sm font-mono border rounded-xl
                                  focus:outline-none focus:ring-2 focus:ring-indigo-500
                                  @error('isbn') border-red-400 bg-red-50 @else border-gray-300 @enderror">
                    @error('isbn')
                        <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                            <span>⚠️</span> {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>

            {{-- Ligne : Stock --}}
            <div class="sm:w-1/2">
                <label for="stock"
                       class="block mb-1.5 text-sm font-medium text-gray-700">
                    Nombre d'exemplaires <span class="text-red-500">*</span>
                </label>
                <div class="flex items-center gap-3"
                     x-data="{ stock: {{ old('stock', 1) }} }">
                    {{-- Bouton - --}}
                    <button type="button"
                            @click="stock = Math.max(1, stock - 1)"
                            class="flex items-center justify-center text-lg text-gray-600 transition border border-gray-300 w-9 h-9 rounded-xl hover:bg-gray-50">
                        −
                    </button>
                    {{-- Input --}}
                    <input type="number"
                           id="stock"
                           name="stock"
                           x-model="stock"
                           min="1"
                           class="w-20 px-3 py-2.5 text-sm text-center border border-gray-300
                                  rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500
                                  @error('stock') border-red-400 @enderror">
                    {{-- Bouton + --}}
                    <button type="button"
                            @click="stock++"
                            class="flex items-center justify-center text-lg text-gray-600 transition border border-gray-300 w-9 h-9 rounded-xl hover:bg-gray-50">
                        +
                    </button>
                </div>
                @error('stock')
                    <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                        <span>⚠️</span> {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Description --}}
            <div>
                <label for="description"
                       class="block mb-1.5 text-sm font-medium text-gray-700">
                    Description
                    <span class="font-normal text-gray-400">(optionnel)</span>
                </label>
                <textarea id="description"
                          name="description"
                          rows="4"
                          placeholder="Résumé du livre..."
                          class="w-full px-4 py-2.5 text-sm border rounded-xl resize-none
                                 focus:outline-none focus:ring-2 focus:ring-indigo-500
                                 @error('description') border-red-400 bg-red-50 @else border-gray-300 @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                        <span>⚠️</span> {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Image de couverture --}}
            <div x-data="{ preview: null }">
                <label class="block mb-1.5 text-sm font-medium text-gray-700">
                    Image de couverture
                    <span class="font-normal text-gray-400">(optionnel)</span>
                </label>

                {{-- Zone de drop --}}
                <label for="cover_image"
                       class="flex flex-col items-center justify-center gap-2 p-6 text-center
                              border-2 border-dashed rounded-xl cursor-pointer transition
                              border-gray-300 hover:border-indigo-400 hover:bg-indigo-50
                              @error('cover_image') border-red-400 bg-red-50 @enderror">

                    {{-- Prévisualisation --}}
                    <template x-if="preview">
                        <img :src="preview"
                             class="object-cover w-24 h-32 mb-2 rounded-lg shadow-md">
                    </template>

                    {{-- Icône par défaut --}}
                    <template x-if="!preview">
                        <div class="text-4xl text-gray-300">🖼️</div>
                    </template>

                    <span class="text-sm text-gray-500">
                        <span x-show="!preview">Cliquez pour choisir une image</span>
                        <span x-show="preview">Cliquez pour changer</span>
                    </span>
                    <span class="text-xs text-gray-400">PNG, JPG, WEBP — max 2 Mo</span>

                    <input type="file"
                           id="cover_image"
                           name="cover_image"
                           accept="image/*"
                           class="sr-only"
                           @change="
                               const file = $event.target.files[0];
                               if (file) {
                                   const reader = new FileReader();
                                   reader.onload = e => preview = e.target.result;
                                   reader.readAsDataURL(file);
                               }
                           ">
                </label>

                @error('cover_image')
                    <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                        <span>⚠️</span> {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Boutons --}}
            <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
                <button type="submit"
                        class="px-6 py-2.5 text-sm font-medium text-white transition
                               bg-indigo-600 rounded-xl hover:bg-indigo-700
                               focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    📚 Ajouter le livre
                </button>
                <a href="{{ route('books.index') }}"
                   class="px-6 py-2.5 text-sm text-gray-700 transition border
                          border-gray-300 rounded-xl hover:bg-gray-50">
                    Annuler
                </a>
            </div>

        </form>
    </div>

</div>
@endsection
