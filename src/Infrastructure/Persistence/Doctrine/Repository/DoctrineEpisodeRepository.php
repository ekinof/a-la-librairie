<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Book;
use App\Domain\Entity\Episode;
use App\Domain\Repository\EpisodeRepositoryInterface;
use DateTimeImmutable;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;

final readonly class DoctrineEpisodeRepository implements EpisodeRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function findOneBySlug(string $slug): ?Episode
    {
        /** @var ?Episode */
        return $this->entityManager->createQueryBuilder()
            ->select('episode', 'podcast', 'speaker', 'book')
            ->from(Episode::class, 'episode')
            ->join('episode.podcast', 'podcast')
            ->leftJoin('episode.speakers', 'speaker')
            ->leftJoin('episode.books', 'book')
            ->where('episode.slug = :slug')
            ->andWhere('episode.deletedAt IS NULL')
            ->setParameter('slug', $slug)
            ->orderBy('speaker.lastName')
            ->addOrderBy('speaker.firstName')
            ->addOrderBy('book.title')
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function search(
        ?string $title,
        ?DateTimeImmutable $dateFrom,
        ?DateTimeImmutable $dateTo,
        int $offset,
        int $limit,
    ): array {
        // The limit applies to the episodes, so the page of ids comes first, without the joins
        // on the collections, which return one row per book and per speaker.
        $ids = $this->createSearchQueryBuilder($title, $dateFrom, $dateTo)
            ->select('episode.id')
            ->orderBy('episode.date', 'DESC')
            ->addOrderBy('episode.id', 'DESC')
            ->setFirstResult($offset)
            ->setMaxResults($limit)
            ->getQuery()
            ->getSingleColumnResult();
        if ([] === $ids) {
            return [];
        }

        /** @var list<Episode> */
        return $this->entityManager->createQueryBuilder()
            ->select('episode', 'podcast', 'speaker', 'book')
            ->from(Episode::class, 'episode')
            ->join('episode.podcast', 'podcast')
            ->leftJoin('episode.speakers', 'speaker')
            ->leftJoin('episode.books', 'book')
            ->where('episode.id IN (:ids)')
            ->setParameter('ids', $ids)
            ->orderBy('episode.date', 'DESC')
            ->addOrderBy('episode.id', 'DESC')
            ->addOrderBy('speaker.lastName')
            ->addOrderBy('speaker.firstName')
            ->addOrderBy('book.title')
            ->getQuery()
            ->getResult();
    }

    public function countSearch(?string $title, ?DateTimeImmutable $dateFrom, ?DateTimeImmutable $dateTo): int
    {
        return (int) $this->createSearchQueryBuilder($title, $dateFrom, $dateTo)
            ->select('COUNT(episode.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findCitingEpisodes(array $books): array
    {
        if ([] === $books) {
            return [];
        }

        $ids = array_map(static fn (Book $book): string => $book->getId()->toRfc4122(), $books);

        // The filter on the books is in a subquery, so that the fetch join loads the complete
        // collection of books of each episode.
        $citing = $this->entityManager->createQueryBuilder()
            ->select('citing.id')
            ->from(Episode::class, 'citing')
            ->join('citing.books', 'citedBook')
            ->where('citedBook.id IN (:ids)');

        /** @var list<Episode> $episodes */
        $episodes = $this->entityManager->createQueryBuilder()
            ->select('episode', 'podcast', 'book')
            ->from(Episode::class, 'episode')
            ->join('episode.podcast', 'podcast')
            ->join('episode.books', 'book')
            ->where(sprintf('episode.id IN (%s)', $citing->getDQL()))
            ->andWhere('episode.deletedAt IS NULL')
            ->setParameter('ids', $ids)
            ->orderBy('episode.date', 'DESC')
            ->addOrderBy('episode.id', 'DESC')
            ->getQuery()
            ->getResult();

        $episodesByBook = [];
        foreach ($episodes as $episode) {
            foreach ($episode->getBooks() as $book) {
                $id = $book->getId()->toRfc4122();
                if (\in_array($id, $ids, true)) {
                    $episodesByBook[$id][] = $episode;
                }
            }
        }

        return $episodesByBook;
    }

    private function createSearchQueryBuilder(
        ?string $title,
        ?DateTimeImmutable $dateFrom,
        ?DateTimeImmutable $dateTo,
    ): QueryBuilder {
        $queryBuilder = $this->entityManager->createQueryBuilder()
            ->select('episode')
            ->from(Episode::class, 'episode')
            ->where('episode.deletedAt IS NULL');

        if (null !== $title && '' !== $title) {
            // PostgreSQL uses the backslash as the escape character of LIKE.
            $queryBuilder
                ->andWhere('LOWER(episode.title) LIKE :title')
                ->setParameter('title', '%' . addcslashes(mb_strtolower($title), '%_\\') . '%');
        }

        if ($dateFrom instanceof DateTimeImmutable) {
            $queryBuilder
                ->andWhere('episode.date >= :dateFrom')
                ->setParameter('dateFrom', $dateFrom, Types::DATE_IMMUTABLE);
        }

        if ($dateTo instanceof DateTimeImmutable) {
            $queryBuilder
                ->andWhere('episode.date <= :dateTo')
                ->setParameter('dateTo', $dateTo, Types::DATE_IMMUTABLE);
        }

        return $queryBuilder;
    }
}
