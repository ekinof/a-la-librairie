<?php

declare(strict_types=1);

namespace App\Domain\Enum;

/**
 * The kind of book. A book has one type.
 */
enum BookTypeEnum: string
{
    case ESSAY = 'essay';
    case BUSINESS = 'business';
    case SCIENCE_FICTION = 'science-fiction';
    case SCIENCE = 'science';
    case MANUAL = 'manual';
    case COMIC = 'comic';
    case HISTORY = 'history';
}
