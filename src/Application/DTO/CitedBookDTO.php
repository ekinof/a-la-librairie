<?php

declare(strict_types=1);

namespace App\Application\DTO;

use App\Domain\Entity\Book;
use App\Domain\Entity\Episode;

/**
 * A book with the episodes that cite it, the most recent first. assets/types/book.ts mirrors this class.
 */
final readonly class CitedBookDTO
{
    /**
     * @param list<EpisodeDTO> $episodes
     */
    public function __construct(
        public string $id,
        public string $title,
        public string $author,
        public ?string $isbn,
        public array $episodes,
    ) {
    }

    /**
     * @param list<Episode> $episodes
     */
    public static function fromEntity(Book $book, array $episodes): self
    {
        return new self(
            $book->getId()->toRfc4122(),
            $book->getTitle(),
            $book->getAuthor(),
            $book->getIsbn(),
            array_map(EpisodeDTO::fromEntity(...), $episodes),
        );
    }
}
