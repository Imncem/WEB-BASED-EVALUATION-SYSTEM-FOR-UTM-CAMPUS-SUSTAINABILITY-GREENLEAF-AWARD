<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Evaluator = 'evaluator';
    case Ptj = 'ptj';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Evaluator => 'Evaluator',
            self::Ptj => 'PTJ',
        };
    }
}
