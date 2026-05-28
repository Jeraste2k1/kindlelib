<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Book;
use App\Models\Loan;
use App\Http\Requests\StoreLoanRequest;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    // ── Mes emprunts ──────────────────────────
    public function index()
    {
        $loans = Auth::user()
            ->books()
            ->withPivot(['id','loaned_at','due_at','returned_at','status'])
            ->orderByPivot('loaned_at', 'desc')
            ->paginate(10);

        return view('loans.index', compact('loans'));
    }

    // ── Emprunter un livre ────────────────────
    public function store(StoreLoanRequest $request, Book $book)
    {
        $user = Auth::user();

        // Vérification : l'utilisateur n'a pas déjà ce livre en cours
        $alreadyLoaned = $user->books()
            ->wherePivot('book_id', $book->id)
            ->wherePivot('status', 'en_cours')
            ->exists();

        if ($alreadyLoaned) {
            return back()->with('error', 'Vous avez déjà ce livre en cours d\'emprunt.');
        }

        if (!$book->is_available) {
            return back()->with('error', 'Ce livre n\'est plus disponible.');
        }

        // Création du prêt via la relation pivot
        $user->books()->attach($book->id, [
            'loaned_at' => now(),
            'due_at'    => now()->addDays(14),   // 14 jours de prêt
            'status'    => 'en_cours',
        ]);

        // Décrémenter le stock
        $book->decrement('stock');

        return redirect()
            ->route('loans.index')
            ->with('success', "« {$book->title} » emprunté jusqu'au " .
                              now()->addDays(14)->format('d/m/Y') . ' !');
    }

    // ── Retourner un livre ────────────────────
    public function return(Loan $loan)
    {
        // Sécurité : seul le propriétaire peut retourner
        abort_unless($loan->user_id === Auth::id(), 403);

        $loan->update([
            'returned_at' => now(),
            'status'      => 'retourné',
        ]);

        // Réincrémenter le stock
        $loan->book->increment('stock');

        return back()->with('success', 'Livre retourné avec succès !');
    }

    // ── Historique global (tous les prêts) ────
    public function history()
    {
        $loans = Loan::with(['user', 'book'])
            ->latest('loaned_at')
            ->paginate(20);

        return view('loans.history', compact('loans'));
    }
}
