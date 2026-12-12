<?php

declare(strict_types=1);

namespace App\Application\Query;

use App\Domain\Enum\BookTagEnum;
use App\Domain\Enum\BookTypeEnum;

/**
 * Searches the books that the episodes cite, the book cited last first.
 * A null type and an empty list of tags do not filter.
 */
final readonly class SearchBooksQuery extends PaginatedQuery
{
    /**
     * @param list<BookTagEnum> $tags a book must have all these tags
     */
    public function __construct(
        int $page = 1,
        int $limit = self::MAX_LIMIT,
        public ?BookTypeEnum $type = null,
        public array $tags = [],
    ) {
        parent::__construct($page, $limit);
    }
}
