<?php
// app/Http/Controllers/BookController.php
namespace App\Http\Controllers;

use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;

class BookController extends Controller
{
    // ── Liste avec recherche et filtres ────────
    public function index()
    {
        $books = Book::query()
            ->when(request('search'), fn($q, $s) => $q->search($s))
            ->when(request('genre'),  fn($q, $g) => $q->ofGenre($g))
            ->when(request('dispo'),  fn($q)      => $q->available())
            ->withCount('currentReaders')           // charge le count SQL
            ->latest()
            ->paginate(12)
            ->withQueryString();                    // conserve les filtres dans la pagination

        return view('books.index', compact('books'));
    }

    // ── Formulaire de création ─────────────────
    public function create()
    {
        return view('books.create');
    }
    

    // ── Enregistrement ────────────────────────
    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')
                                           ->store('covers', 'public');
        }

        Book::create($data);

        return redirect()
            ->route('books.index')
            ->with('success', 'Livre ajouté avec succès !');
    }

    // ── Détail (Route Model Binding auto) ─────
    public function show(Book $book)
    {
        $book->load(['currentReaders']);  // eager loading
        return view('books.show', compact('book'));
    }

    // ── Formulaire d'édition ──────────────────
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    // ── Mise à jour ───────────────────────────
    public function update(UpdateBookRequest $request, Book $book)
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')
                                           ->store('covers', 'public');
        }

        $book->update($data);

        return redirect()
            ->route('books.show', $book)
            ->with('success', 'Livre mis à jour.');
    }

    // ── Suppression douce ─────────────────────
    public function destroy(Book $book)
    {
        // On bloque si des prêts sont en cours
        if ($book->currentReaders()->exists()) {
            return back()->with('error',
                'Impossible de supprimer : ce livre est actuellement emprunté.');
        }

        $book->delete();   // SoftDelete

        return redirect()
            ->route('books.index')
            ->with('success', 'Livre supprimé.');
    }
}


