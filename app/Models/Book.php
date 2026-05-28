<?php
// app/Models/Book.php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'title', 'author', 'isbn', 'description',
        'cover_image', 'stock', 'genre',
    ];

    protected function casts(): array
    {
        return ['stock' => 'integer'];
    }

    // ── Relations ──────────────────────────────

    /**
     * Lecteurs ayant emprunté ce livre (tous historiques confondus).
     */
    public function readers()
    {
        return $this->belongsToMany(User::class, 'book_user')
                    ->withPivot(['loaned_at', 'due_at', 'returned_at', 'status'])
                    ->withTimestamps()
                    ->using(Loan::class);
    }

    /**
     * Lecteurs qui ont ce livre en cours d'emprunt.
     */
    public function currentReaders()
    {
        return $this->readers()->wherePivot('status', 'en_cours');
    }

    // ── Scopes ─────────────────────────────────

    /**
     * Livres encore disponibles à l'emprunt.
     */
    public function scopeAvailable($query)
    {
        return $query->where('stock', '>', 0);
    }

    /**
     * Filtre par genre.
     */
    public function scopeOfGenre($query, string $genre)
    {
        return $query->where('genre', $genre);
    }

    /**
     * Recherche textuelle titre + auteur.
     */
    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('author', 'like', "%{$term}%");
        });
    }

    // ── Accesseurs ─────────────────────────────

    /**
     * Indique si le livre est disponible.
     */
    public function getIsAvailableAttribute(): bool
    {
        return $this->stock > 0;
    }

    /**
     * Badge lisible pour le statut de disponibilité.
     */
    public function getAvailabilityLabelAttribute(): string
    {
        return $this->is_available
            ? "Disponible ({$this->stock})"
            : 'Indisponible';
    }
}
