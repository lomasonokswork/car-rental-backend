<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum Fuel: string implements HasLabel
{
    case Petrol = 'petrol';
    case Diesel = 'diesel';
    case Hybrid = 'hybrid';
    case Electric = 'electric';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Petrol => 'Benzīns',
            self::Diesel => 'Dīzelis',
            self::Hybrid => 'Hibrīds',
            self::Electric => 'Elektro',
        };
    }
}