<?php

declare(strict_types=1);

namespace App\Application\DTO;

/**
 * A page of the book search, with the types and the tags that still match a book, so that the client
 * disables the other filters without a second request. assets/types/book.ts mirrors this class.
 */
final readonly class BookPageDTO
{
    /**
     * @param list<CitedBookDTO> $items
     */
    public function __construct(
        public array $items,
        public int $page,
        public int $limit,
        public int $total,
        public BookFiltersDTO $filters,
    ) {
    }
}
