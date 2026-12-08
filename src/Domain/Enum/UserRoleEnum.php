<?php

declare(strict_types=1);

namespace App\Domain\Enum;

enum UserRoleEnum: string
{
    case ADMIN = 'admin';

    public function toSecurityRole(): string
    {
        return match ($this) {
            self::ADMIN => 'ROLE_ADMIN',
        };
    }
}
