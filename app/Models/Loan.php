<?php

// app/Models/Loan.php
namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Carbon\Carbon;

class Loan extends Pivot
{
    protected $table = 'book_user';
    public $incrementing = false;

    public function book()
    {
        return $this->belongsTo(Book::class)->withTrashed();
        // withTrashed() permet de trouver le livre même s'il est "supprimé"
    }
    protected function casts(): array
    {
        return [
            'loaned_at'   => 'datetime',
            'due_at'      => 'datetime',
            'returned_at' => 'datetime',
        ];
    }

    // ── Accesseur : retard ────────────────────

    /**
     * Nombre de jours de retard (0 si pas en retard).
     */
    public function getOverdueDaysAttribute(): int
    {
        if ($this->status === 'retourné' || !$this->due_at) {
            return 0;
        }
        return max(0, now()->diffInDays($this->due_at, false) * -1);
    }

    /**
     * Libellé coloré pour les vues Blade.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'en_cours'  => '<span class="badge-blue">En cours</span>',
            'retourné'  => '<span class="badge-green">Retourné</span>',
            'en_retard' => '<span class="badge-red">En retard</span>',
            default     => $this->status,
        };
    }
}
