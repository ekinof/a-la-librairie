<?php

declare(strict_types=1);

namespace App\Domain\Enum;

enum SpeakerRoleEnum: string
{
    case OWNER = 'owner';
    case GUEST = 'guest';
}
