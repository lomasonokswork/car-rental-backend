<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum Transmission: string implements HasLabel
{
    case Manual = 'manual';
    case Automatic = 'automatic';

    // latvisks nosaukums
    public function getLabel(): ?string
    {
        return match ($this) {
            self::Manual => 'Manuālā',
            self::Automatic => 'Automātiskā',
        };
    }
}