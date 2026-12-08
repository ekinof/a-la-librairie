<?php

declare(strict_types=1);

namespace App\Application\DTO;

use App\Domain\Entity\Book;
use App\Domain\Entity\Episode;

/**
 * A book as an episode cites it. commitHash is the hash that the timeline shows for the book.
 */
final readonly class BookDTO
{
    public function __construct(
        public string $id,
        public string $title,
        public string $author,
        public ?string $isbn,
        public string $commitHash,
    ) {
    }

    public static function fromEntity(Book $book, Episode $episode): self
    {
        return new self(
            $book->getId()->toRfc4122(),
            $book->getTitle(),
            $book->getAuthor(),
            $book->getIsbn(),
            $episode->getCommitHash($book),
        );
    }
}
