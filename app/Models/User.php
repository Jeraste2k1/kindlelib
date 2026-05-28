<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasUuids;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }



    // ── Relations ──────────────────────────────

    /**
     * Livres actuellement empruntés par ce lecteur.
     */
    public function books()
    {
        return $this->belongsToMany(Book::class, 'book_user')
                    ->withPivot(['loaned_at', 'due_at', 'returned_at', 'status'])
                    ->withTimestamps()
                    ->using(Loan::class);       
    }

    /**
     * Emprunts en cours uniquement.
     */
    public function activeLoans()
    {
        return $this->books()->wherePivot('status', 'en_cours');
    }

    // ── Accesseur ──────────────────────────────

    /**
     * Nombre d'emprunts actifs.
     */
    public function getActiveLoanCountAttribute(): int
    {
        return $this->activeLoans()->count();
    }
}
