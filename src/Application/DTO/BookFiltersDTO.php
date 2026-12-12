<?php

declare(strict_types=1);

namespace App\Application\DTO;

use App\Domain\Enum\BookTagEnum;
use App\Domain\Enum\BookTypeEnum;

/**
 * The types and the tags that still match a book, among the books that the episodes cite.
 * assets/types/book.ts mirrors this class.
 */
final readonly class BookFiltersDTO
{
    /**
     * @param list<BookTypeEnum> $types
     * @param list<BookTagEnum>  $tags
     */
    public function __construct(
        public array $types,
        public array $tags,
    ) {
    }
}
