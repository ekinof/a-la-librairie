<?php

declare(strict_types=1);

namespace App\Application\DTO;

use App\Domain\Entity\Book;
use App\Domain\Entity\Episode;
use App\Domain\Entity\Speaker;

/**
 * An episode with its speakers and its books. The deleted speakers and books are left out.
 */
final readonly class EpisodeDetailsDTO
{
    /**
     * @param list<SpeakerDTO> $speakers
     * @param list<BookDTO> $books
     */
    public function __construct(
        public string $id,
        public string $title,
        public string $shortTitle,
        public string $slug,
        public string $date,
        public string $podcast,
        public string $youtubeUrl,
        public ?string $location,
        public array $speakers,
        public array $books,
    ) {
    }

    public static function fromEntity(Episode $episode): self
    {
        $speakers = $episode->getSpeakers()->filter(static fn (Speaker $speaker): bool => !$speaker->isDeleted());
        $books = $episode->getBooks()
            ->filter(static fn (Book $book): bool => !$book->isDeleted())
            ->map(static fn (Book $book): BookDTO => BookDTO::fromEntity($book, $episode));

        return new self(
            $episode->getId()->toRfc4122(),
            $episode->getTitle(),
            $episode->getShortTitle(),
            $episode->getSlug(),
            $episode->getDate()->format('Y-m-d'),
            $episode->getPodcast()->getName(),
            $episode->getYoutubeUrl(),
            $episode->getLocation(),
            array_values($speakers->map(SpeakerDTO::fromEntity(...))->toArray()),
            array_values($books->toArray()),
        );
    }
}
