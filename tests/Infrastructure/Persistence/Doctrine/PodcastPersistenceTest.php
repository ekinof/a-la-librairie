<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Persistence\Doctrine;

use App\Domain\Entity\Podcast;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Clock\Test\ClockSensitiveTrait;

final class PodcastPersistenceTest extends KernelTestCase
{
    use ClockSensitiveTrait;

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

    public function testAPodcastIsSavedAndReloaded(): void
    {
        self::mockTime('2026-12-08 10:00:00');
        $podcast = new Podcast('À la librairie', 'https://www.youtube.com/@alalibrairie');

        $this->entityManager->persist($podcast);
        $this->entityManager->flush();
        $this->entityManager->clear();

        $reloaded = $this->entityManager->find(Podcast::class, $podcast->getId());
        self::assertInstanceOf(Podcast::class, $reloaded);
        self::assertSame('À la librairie', $reloaded->getName());
        self::assertSame('https://www.youtube.com/@alalibrairie', $reloaded->getYoutubeUrl());
        self::assertEquals(new \DateTimeImmutable('2026-12-08 10:00:00'), $reloaded->getCreatedAt());
    }
}
