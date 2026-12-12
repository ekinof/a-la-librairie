<?php

declare(strict_types=1);

namespace App\Application\Query;

use App\Domain\Enum\BookTagEnum;
use App\Domain\Enum\BookTypeEnum;

/**
 * Gets the types and the tags that still match a book with these criteria,
 * so that the client disables the other ones.
 */
final readonly class GetBookFiltersQuery
{
    /**
     * @param list<BookTagEnum> $tags
     */
    public function __construct(
        public ?BookTypeEnum $type = null,
        public array $tags = [],
    ) {
    }
}
