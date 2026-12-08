<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Http\Controller\Episode;

use App\Tests\Foundry\Factory\EpisodeFactory;
use App\Tests\Foundry\Factory\PodcastFactory;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Zenstruck\Foundry\Test\Factories;

final class ListEpisodesActionTest extends WebTestCase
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

    public function testItListsTheEpisodesThatAreNotDeletedTheMostRecentFirst(): void
    {
        $podcast = PodcastFactory::createOne(['name' => 'À la French']);
        EpisodeFactory::createOne([
            'podcast' => $podcast,
            'title' => 'Le premier épisode',
            'shortTitle' => 'S01E01',
            'slug' => 'le-premier-episode',
            'date' => new DateTimeImmutable('2025-09-01'),
        ]);
        EpisodeFactory::createOne([
            'podcast' => $podcast,
            'title' => 'Le deuxième épisode',
            'shortTitle' => 'S01E02',
            'slug' => 'le-deuxieme-episode',
            'date' => new DateTimeImmutable('2025-10-01'),
        ]);
        $deleted = EpisodeFactory::createOne(['podcast' => $podcast, 'date' => new DateTimeImmutable('2025-11-01')]);
        $deleted->delete(new DateTimeImmutable());
        $this->entityManager->flush();

        $this->client->request('GET', '/api/episodes');

        self::assertResponseIsSuccessful();
        self::assertResponseHeaderSame('Content-Type', 'application/json');
        $episodes = json_decode((string) $this->client->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR);
        self::assertIsArray($episodes);
        self::assertSame(['le-deuxieme-episode', 'le-premier-episode'], array_column($episodes, 'slug'));
        self::assertSame([
            'title' => 'Le deuxième épisode',
            'shortTitle' => 'S01E02',
            'slug' => 'le-deuxieme-episode',
            'date' => '2025-10-01',
            'podcast' => 'À la French',
        ], array_diff_key($episodes[0], ['id' => true]));
    }
}
