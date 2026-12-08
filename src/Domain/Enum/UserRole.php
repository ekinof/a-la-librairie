<?php

declare(strict_types=1);

namespace App\Domain\Enum;

enum UserRole: string
{
    case Admin = 'admin';

    public function toSecurityRole(): string
    {
        return match ($this) {
            self::Admin => 'ROLE_ADMIN',
        };
    }
}
