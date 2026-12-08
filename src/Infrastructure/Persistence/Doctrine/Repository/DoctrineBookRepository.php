<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Book;
use App\Domain\Entity\Episode;
use App\Domain\Repository\BookRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;

final readonly class DoctrineBookRepository implements BookRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function findCited(int $offset, int $limit): array
    {
        /** @var list<Book> */
        return $this->createCitedQueryBuilder()
            ->addSelect('MAX(episode.date) AS HIDDEN lastCitedOn')
            ->groupBy('book')
            ->orderBy('lastCitedOn', 'DESC')
            ->addOrderBy('book.title')
            ->addOrderBy('book.id')
            ->setFirstResult($offset)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function countCited(): int
    {
        return (int) $this->createCitedQueryBuilder()
            ->select('COUNT(DISTINCT book.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    private function createCitedQueryBuilder(): QueryBuilder
    {
        // Episode::$books has no inverse side on Book, so the join goes through MEMBER OF.
        return $this->entityManager->createQueryBuilder()
            ->select('book')
            ->from(Book::class, 'book')
            ->join(Episode::class, 'episode', 'WITH', 'book MEMBER OF episode.books')
            ->where('book.deletedAt IS NULL')
            ->andWhere('episode.deletedAt IS NULL');
    }
}
