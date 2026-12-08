<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Persistence\Doctrine;

use App\Domain\Entity\Book;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class BookPersistenceTest extends KernelTestCase
{
    private EntityManagerInterface $entityManager;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $this->entityManager->getConnection()->beginTransaction();
    }

    protected function tearDown(): void
    {
        $this->entityManager->getConnection()->rollBack();
        parent::tearDown();
    }

    public function testTwoBooksCannotShareAnIsbn(): void
    {
        $this->entityManager->persist(new Book('Le Nom de la rose', 'Umberto Eco', '9782253033134'));
        $this->entityManager->persist(new Book('Another title', 'Someone', '9782253033134'));

        $this->expectException(UniqueConstraintViolationException::class);

        $this->entityManager->flush();
    }

    public function testADeletedBookDoesNotBlockItsIsbn(): void
    {
        $deleted = new Book('Le Nom de la rose', 'Umberto Eco', '9782253033134');
        $deleted->delete(new \DateTimeImmutable());
        $this->entityManager->persist($deleted);
        $this->entityManager->persist(new Book('Le Nom de la rose', 'Umberto Eco', '9782253033134'));

        $this->entityManager->flush();

        $this->expectNotToPerformAssertions();
    }

    public function testSeveralBooksCanHaveNoIsbn(): void
    {
        $this->entityManager->persist(new Book('Le Nom de la rose', 'Umberto Eco'));
        $this->entityManager->persist(new Book('Another title', 'Someone'));

        $this->entityManager->flush();

        $this->expectNotToPerformAssertions();
    }
}
