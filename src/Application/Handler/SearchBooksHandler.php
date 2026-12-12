<?php

declare(strict_types=1);

namespace App\Application\Handler;

use App\Application\DTO\BookFiltersDTO;
use App\Application\DTO\BookPageDTO;
use App\Application\DTO\CitedBookDTO;
use App\Application\Query\SearchBooksQuery;
use App\Domain\Entity\Book;
use App\Domain\Repository\BookRepositoryInterface;
use App\Domain\Repository\EpisodeRepositoryInterface;

final readonly class SearchBooksHandler
{
    public function __construct(
        private BookRepositoryInterface $bookRepository,
        private EpisodeRepositoryInterface $episodeRepository,
    ) {
    }

    /**
     * The selected type does not restrict the types of the filters, so that the client can replace it by another one.
     */
    public function __invoke(SearchBooksQuery $query): BookPageDTO
    {
        $books = $this->bookRepository->findCited($query->offset(), $query->limit, $query->type, $query->tags);
        $episodesByBook = $this->episodeRepository->findCitingEpisodes($books);

        return new BookPageDTO(
            array_map(
                static fn (Book $book): CitedBookDTO => CitedBookDTO::fromEntity(
                    $book,
                    $episodesByBook[$book->getId()->toRfc4122()] ?? [],
                ),
                $books,
            ),
            $query->page,
            $query->limit,
            $this->bookRepository->countCited($query->type, $query->tags),
            new BookFiltersDTO(
                $this->bookRepository->findCitedTypes($query->tags),
                $this->bookRepository->findCitedTags($query->type, $query->tags),
            ),
        );
    }
}
