<?php

declare(strict_types=1);

namespace App\Tests\Domain\Entity;

use App\Domain\Entity\Book;
use App\Domain\Entity\Episode;
use App\Domain\Entity\Speaker;
use App\Domain\Enum\SpeakerRoleEnum;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\UuidV7;

final class EpisodeTest extends TestCase
{
    public function testItHasAUuidV7(): void
    {
        self::assertInstanceOf(UuidV7::class, $this->createEpisode()->getId());
    }

    public function testItKeepsItsProperties(): void
    {
        $episode = new Episode(
            'Le premier épisode',
            'S01E01',
            'le-premier-episode',
            'https://www.youtube.com/watch?v=abc',
            new \DateTimeImmutable('2026-12-08'),
            'Paris',
        );

        self::assertSame('Le premier épisode', $episode->getTitle());
        self::assertSame('S01E01', $episode->getShortTitle());
        self::assertSame('le-premier-episode', $episode->getSlug());
        self::assertSame('https://www.youtube.com/watch?v=abc', $episode->getYoutubeUrl());
        self::assertEquals(new \DateTimeImmutable('2026-12-08'), $episode->getDate());
        self::assertSame('Paris', $episode->getLocation());
    }

    public function testTheLocationIsOptional(): void
    {
        self::assertNull($this->createEpisode()->getLocation());
    }

    public function testASpeakerIsAddedOnceAndRemoved(): void
    {
        $episode = $this->createEpisode();
        $guest = new Speaker('Jane', 'Doe', SpeakerRoleEnum::GUEST);

        $episode->addSpeaker($guest);
        $episode->addSpeaker($guest);
        self::assertSame([$guest], $episode->getSpeakers()->toArray());

        $episode->removeSpeaker($guest);
        self::assertCount(0, $episode->getSpeakers());
    }

    public function testABookIsAddedOnceAndRemoved(): void
    {
        $episode = $this->createEpisode();
        $book = new Book('Le Nom de la rose', 'Umberto Eco', '9782253033134');

        $episode->addBook($book);
        $episode->addBook($book);
        self::assertSame([$book], $episode->getBooks()->toArray());

        $episode->removeBook($book);
        self::assertCount(0, $episode->getBooks());
    }

    public function testTheCommitHashOfABookIsTheStartOfTheSha1OfTheTitles(): void
    {
        $episode = new Episode(
            "On a testé le futur de l'IA Vocale avec Neil Zeghidour",
            'S01E04',
            'on-a-teste-le-futur-de-l-ia-vocale-avec-neil-zeghidour',
            'https://www.youtube.com/watch?v=E5c6gpNI2rY',
            new \DateTimeImmutable('2026-01-13'),
        );

        self::assertSame('5c3d1ee', $episode->getCommitHash(new Book('Les Furtifs', 'Alain Damasio')));
    }

    private function createEpisode(): Episode
    {
        return new Episode(
            'Le premier épisode',
            'S01E01',
            'le-premier-episode',
            'https://www.youtube.com/watch?v=abc',
            new \DateTimeImmutable('2026-12-08'),
        );
    }

    public function testUpdateChangesTheProperties(): void
    {
        $episode = $this->createEpisode();

        $episode->update('Le second épisode', 'S01E02', 'le-second-episode', 'https://www.youtube.com/watch?v=def', new \DateTimeImmutable('2026-12-15'), 'Lyon');

        self::assertSame('Le second épisode', $episode->getTitle());
        self::assertSame('S01E02', $episode->getShortTitle());
        self::assertSame('le-second-episode', $episode->getSlug());
        self::assertSame('https://www.youtube.com/watch?v=def', $episode->getYoutubeUrl());
        self::assertEquals(new \DateTimeImmutable('2026-12-15'), $episode->getDate());
        self::assertSame('Lyon', $episode->getLocation());
    }

    public function testUpdateKeepsTheDateInstanceWhenTheDateIsEqual(): void
    {
        // Doctrine compares objects by identity: a new instance with the same value would trigger an UPDATE.
        $episode = $this->createEpisode();
        $date = $episode->getDate();

        $episode->update('Le premier épisode', 'S01E01', 'le-premier-episode', 'https://www.youtube.com/watch?v=abc', new \DateTimeImmutable('2026-12-08'), null);

        self::assertSame($date, $episode->getDate());
    }
}
