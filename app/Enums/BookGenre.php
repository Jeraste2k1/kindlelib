<?php

namespace App\Enums;

enum BookGenre: string
{
    case Roman          = 'roman';
    case ScienceFiction = 'science-fiction';
    case Policier       = 'policier';
    case Biographie     = 'biographie';
    case Technique      = 'technique';
    case Autre          = 'autre';

    public function label(): string
    {
        return match($this) {
            self::Roman          => 'Roman',
            self::ScienceFiction => 'Science-fiction',
            self::Policier       => 'Policier',
            self::Biographie     => 'Biographie',
            self::Technique      => 'Technique',
            self::Autre          => 'Autre',
        };
    }


    public function emoji(): string
    {
        return match($this) {
            self::Roman          => '📖',
            self::ScienceFiction => '🚀',
            self::Policier       => '🔍',
            self::Biographie     => '👤',
            self::Technique      => '💻',
            self::Autre          => '📚',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
