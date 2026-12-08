<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Persistence\Doctrine;

use App\Domain\Entity\Book;
use App\Domain\Entity\Episode;
use App\Domain\Entity\Podcast;
use App\Domain\Entity\Speaker;
use App\Domain\Enum\SpeakerRoleEnum;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class EpisodePersistenceTest extends KernelTestCase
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

    public function testAnEpisodeIsSavedWithItsPodcastSpeakersAndBooks(): void
    {
        $podcast = $this->createPodcast();
        $guest = new Speaker('Jane', 'Doe', SpeakerRoleEnum::GUEST);
        $book = new Book('Le Nom de la rose', 'Umberto Eco', '9782253033134');
        $episode = $this->createEpisode($podcast, 'S01E01', 'le-premier-episode');
        $episode->addSpeaker($guest);
        $episode->addBook($book);
        $this->entityManager->persist($guest);
        $this->entityManager->persist($book);
        $this->entityManager->persist($episode);
        $this->entityManager->flush();
        $this->entityManager->clear();

        $reloaded = $this->entityManager->find(Episode::class, $episode->getId());

        self::assertInstanceOf(Episode::class, $reloaded);
        self::assertTrue($podcast->getId()->equals($reloaded->getPodcast()->getId()));
        self::assertEquals(new \DateTimeImmutable('2026-12-08'), $reloaded->getDate());
        self::assertCount(1, $reloaded->getSpeakers());
        self::assertCount(1, $reloaded->getBooks());
    }

    public function testTwoEpisodesCannotShareASlug(): void
    {
        $podcast = $this->createPodcast();
        $this->entityManager->persist($this->createEpisode($podcast, 'S01E01', 'same-slug'));
        $this->entityManager->persist($this->createEpisode($podcast, 'S01E02', 'same-slug'));

        $this->expectException(UniqueConstraintViolationException::class);

        $this->entityManager->flush();
    }

    public function testTwoEpisodesOfAPodcastCannotShareAShortTitle(): void
    {
        $podcast = $this->createPodcast();
        $this->entityManager->persist($this->createEpisode($podcast, 'S01E01', 'first'));
        $this->entityManager->persist($this->createEpisode($podcast, 'S01E01', 'second'));

        $this->expectException(UniqueConstraintViolationException::class);

        $this->entityManager->flush();
    }

    public function testEpisodesOfTwoPodcastsCanShareAShortTitle(): void
    {
        $this->entityManager->persist($this->createEpisode($this->createPodcast(), 'S01E01', 'first'));
        $this->entityManager->persist($this->createEpisode($this->createPodcast(), 'S01E01', 'second'));

        $this->entityManager->flush();

        $this->expectNotToPerformAssertions();
    }

    private function createPodcast(): Podcast
    {
        $podcast = new Podcast('À la librairie', 'https://www.youtube.com/@alalibrairie');
        $this->entityManager->persist($podcast);

        return $podcast;
    }

    private function createEpisode(Podcast $podcast, string $shortTitle, string $slug): Episode
    {
        return new Episode(
            $podcast,
            'Un épisode',
            $shortTitle,
            $slug,
            'https://www.youtube.com/watch?v=abc',
            new \DateTimeImmutable('2026-12-08'),
        );
    }
}
