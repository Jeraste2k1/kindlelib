<?php

namespace App\Enums;

enum LoanStatus: string
{
    case EnCours   = 'en_cours';
    case Retourne  = 'retourné';
    case EnRetard  = 'en_retard';


    public function label(): string
    {
        return match($this) {
            self::EnCours  => 'En cours',
            self::Retourne => 'Retourné',
            self::EnRetard => 'En retard',
        };
    }

    // Couleur Bootstrap associée
    public function color(): string
    {
        return match($this) {
            self::EnCours  => 'primary',
            self::Retourne => 'success',
            self::EnRetard => 'danger',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::EnCours  => 'bi-clock',
            self::Retourne => 'bi-check-circle',
            self::EnRetard => 'bi-exclamation-triangle',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
