<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Http\Controller\Episode;

use App\Domain\Enum\BookTagEnum;
use App\Domain\Enum\BookTypeEnum;
use App\Domain\Enum\SpeakerRoleEnum;
use App\Tests\Foundry\Factory\BookFactory;
use App\Tests\Foundry\Factory\EpisodeFactory;
use App\Tests\Foundry\Factory\SpeakerFactory;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Zenstruck\Foundry\Test\Factories;

final class GetOneEpisodeActionTest extends WebTestCase
{
    use Factories;

    private KernelBrowser $client;

    private EntityManagerInterface $entityManager;

    protected function setUp(): void
    {
        $this->client = self::createClient();
        $this->client->disableReboot();
        $this->entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $this->entityManager->getConnection()->beginTransaction();
    }

    protected function tearDown(): void
    {
        $this->entityManager->getConnection()->rollBack();
        parent::tearDown();
    }

    public function testItReturnsTheEpisodeWithItsSpeakersAndItsBooks(): void
    {
        $episode = EpisodeFactory::createOne([
            'title' => 'Le premier épisode',
            'shortTitle' => 'S01E01',
            'slug' => 'le-premier-episode',
            'youtubeUrl' => 'https://www.youtube.com/watch?v=abcdefghijk',
            'date' => new DateTimeImmutable('2025-09-01'),
            'location' => 'Paris',
        ]);
        $owner = SpeakerFactory::createOne([
            'firstName' => 'Jean-Baptiste',
            'lastName' => 'Kempf',
            'role' => SpeakerRoleEnum::OWNER,
            'handle' => '@jbkempf',
        ]);
        $guest = SpeakerFactory::createOne([
            'firstName' => 'Jane',
            'lastName' => 'Doe',
            'role' => SpeakerRoleEnum::GUEST,
            'handle' => null,
        ]);
        $deletedSpeaker = SpeakerFactory::createOne();
        $book = BookFactory::createOne([
            'title' => 'Le Nom de la rose',
            'author' => 'Umberto Eco',
            'isbn' => '9782253033134',
            'type' => BookTypeEnum::ESSAY,
            'tags' => [BookTagEnum::PHILOSOPHY, BookTagEnum::LANGUAGE],
        ]);
        $deletedBook = BookFactory::createOne();
        foreach ([$owner, $guest, $deletedSpeaker] as $speaker) {
            $episode->addSpeaker($speaker);
        }
        $episode->addBook($book);
        $episode->addBook($deletedBook);
        $deletedSpeaker->delete(new DateTimeImmutable());
        $deletedBook->delete(new DateTimeImmutable());
        $this->entityManager->flush();
        $this->entityManager->clear();

        $this->client->request('GET', '/api/episodes/le-premier-episode');

        self::assertResponseIsSuccessful();
        self::assertSame([
            'id' => $episode->getId()->toRfc4122(),
            'title' => 'Le premier épisode',
            'shortTitle' => 'S01E01',
            'slug' => 'le-premier-episode',
            'date' => '2025-09-01',
            'youtubeUrl' => 'https://www.youtube.com/watch?v=abcdefghijk',
            'location' => 'Paris',
            'speakers' => [
                [
                    'id' => $guest->getId()->toRfc4122(),
                    'firstName' => 'Jane',
                    'lastName' => 'Doe',
                    'role' => 'guest',
                    'handle' => null,
                ],
                [
                    'id' => $owner->getId()->toRfc4122(),
                    'firstName' => 'Jean-Baptiste',
                    'lastName' => 'Kempf',
                    'role' => 'owner',
                    'handle' => '@jbkempf',
                ],
            ],
            'books' => [
                [
                    'id' => $book->getId()->toRfc4122(),
                    'title' => 'Le Nom de la rose',
                    'author' => 'Umberto Eco',
                    'isbn' => '9782253033134',
                    'type' => 'essay',
                    'tags' => ['philosophy', 'language'],
                    'commitHash' => substr(sha1("Le premier épisode\nLe Nom de la rose"), 0, 7),
                ],
            ],
        ], json_decode((string) $this->client->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR));
    }

    public function testAnUnknownSlugReturnsNotFound(): void
    {
        $this->client->request('GET', '/api/episodes/unknown');

        self::assertResponseStatusCodeSame(404);
    }

    public function testADeletedEpisodeReturnsNotFound(): void
    {
        $episode = EpisodeFactory::createOne(['slug' => 'un-episode-supprime']);
        $episode->delete(new DateTimeImmutable());
        $this->entityManager->flush();

        $this->client->request('GET', '/api/episodes/un-episode-supprime');

        self::assertResponseStatusCodeSame(404);
    }
}
