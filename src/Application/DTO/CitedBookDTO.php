<?php

declare(strict_types=1);

namespace App\Application\DTO;

use App\Domain\Entity\Book;
use App\Domain\Entity\Episode;
use App\Domain\Enum\BookTagEnum;
use App\Domain\Enum\BookTypeEnum;

/**
 * A book with the episodes that cite it, the most recent first. assets/types/book.ts mirrors this class.
 */
final readonly class CitedBookDTO
{
    /**
     * @param list<BookTagEnum> $tags
     * @param list<EpisodeDTO>  $episodes
     */
    public function __construct(
        public string $id,
        public string $title,
        public string $author,
        public ?string $isbn,
        public ?BookTypeEnum $type,
        public array $tags,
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
            $book->getType(),
            $book->getTags(),
            array_map(EpisodeDTO::fromEntity(...), $episodes),
        );
    }
}
