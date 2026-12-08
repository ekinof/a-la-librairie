<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Http\Controller\Episode;

use App\Domain\Entity\Episode;
use App\Domain\Entity\Podcast;
use App\Tests\Foundry\Factory\BookFactory;
use App\Tests\Foundry\Factory\EpisodeFactory;
use App\Tests\Foundry\Factory\PodcastFactory;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Zenstruck\Foundry\Test\Factories;

final class SearchEpisodesActionTest extends WebTestCase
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

    public function testWithoutCriteriaItReturnsTheFirstPageOfTheEpisodesThatAreNotDeleted(): void
    {
        $podcast = PodcastFactory::createOne(['name' => 'À la French']);
        $this->createEpisode('Le premier épisode', 'S01E01', '2025-09-01', $podcast);
        $this->createEpisode('Le deuxième épisode', 'S01E02', '2025-10-01', $podcast, 'https://www.youtube.com/watch?v=abcdefghijk');
        $deleted = $this->createEpisode('Un épisode supprimé', 'S01E03', '2025-11-01', $podcast);
        $deleted->delete(new DateTimeImmutable());
        $this->entityManager->flush();

        $this->client->request('POST', '/api/episodes/search');

        self::assertResponseIsSuccessful();
        $page = $this->responseData();
        self::assertSame(1, $page['page']);
        self::assertSame(50, $page['limit']);
        self::assertSame(2, $page['total']);
        self::assertSame(['S01E02', 'S01E01'], array_column($page['items'], 'shortTitle'));
        self::assertSame([
            'title' => 'Le deuxième épisode',
            'shortTitle' => 'S01E02',
            'slug' => 's01e02',
            'date' => '2025-10-01',
            'podcast' => 'À la French',
            'youtubeUrl' => 'https://www.youtube.com/watch?v=abcdefghijk',
            'location' => null,
            'speakers' => [],
            'books' => [],
        ], array_diff_key($page['items'][0], ['id' => true]));
    }

    public function testEachEpisodeComesWithItsBooksAndCountsOnceInTheLimit(): void
    {
        $withBooks = $this->createEpisode('Trois livres', 'S01E02', '2025-10-01');
        foreach (['Le Nom de la rose', 'Les Furtifs', 'Candide'] as $title) {
            $withBooks->addBook(BookFactory::createOne(['title' => $title]));
        }
        $deletedBook = BookFactory::createOne(['title' => 'Un livre supprimé']);
        $withBooks->addBook($deletedBook);
        $deletedBook->delete(new DateTimeImmutable());
        $this->createEpisode('Sans livre', 'S01E01', '2025-09-01');
        $this->entityManager->flush();
        $this->entityManager->clear();

        $this->client->jsonRequest('POST', '/api/episodes/search', ['limit' => 1]);

        $page = $this->responseData();
        self::assertSame(2, $page['total']);
        self::assertSame(['S01E02'], array_column($page['items'], 'shortTitle'));
        /** @var list<array<string, mixed>> $books */
        $books = $page['items'][0]['books'];
        self::assertSame(['Candide', 'Le Nom de la rose', 'Les Furtifs'], array_column($books, 'title'));
        self::assertSame(substr(sha1("Trois livres\nCandide"), 0, 7), $books[0]['commitHash']);
    }

    public function testItSearchesTheTitleWithoutCase(): void
    {
        $this->createEpisode('Les prédictions pour 2026', 'S01E05', '2026-01-20');
        $this->createEpisode('Le futur de l\'IA vocale', 'S01E04', '2025-12-15');
        $this->createEpisode('Un épisode sans rapport', 'S02E01', '2025-12-01');

        $this->client->jsonRequest('POST', '/api/episodes/search', ['title' => 'PRÉDICTIONS']);

        self::assertSame(['S01E05'], array_column($this->responseData()['items'], 'shortTitle'));
    }

    public function testTheWildcardsOfLikeAreSearchedAsText(): void
    {
        $this->createEpisode('100% IA', 'S01E01', '2025-09-01');
        $this->createEpisode('Rien à voir 10 fois', 'S01E02', '2025-10-01');

        $this->client->jsonRequest('POST', '/api/episodes/search', ['title' => '0%']);

        self::assertSame(['S01E01'], array_column($this->responseData()['items'], 'shortTitle'));
    }

    public function testItSearchesBetweenTwoDatesIncluded(): void
    {
        $this->createEpisode('Épisode 1', 'S01E01', '2025-09-01');
        $this->createEpisode('Épisode 2', 'S01E02', '2025-10-01');
        $this->createEpisode('Épisode 3', 'S01E03', '2025-11-01');
        $this->createEpisode('Épisode 4', 'S01E04', '2025-12-01');

        $this->client->jsonRequest('POST', '/api/episodes/search', ['dateFrom' => '2025-10-01', 'dateTo' => '2025-11-01']);
        self::assertSame(['S01E03', 'S01E02'], array_column($this->responseData()['items'], 'shortTitle'));

        $this->client->jsonRequest('POST', '/api/episodes/search', ['dateFrom' => '2025-11-01']);
        self::assertSame(['S01E04', 'S01E03'], array_column($this->responseData()['items'], 'shortTitle'));

        $this->client->jsonRequest('POST', '/api/episodes/search', ['dateTo' => '2025-09-01']);
        self::assertSame(['S01E01'], array_column($this->responseData()['items'], 'shortTitle'));
    }

    public function testItCombinesTheTitleAndTheDates(): void
    {
        $this->createEpisode('IA et énergie', 'S01E01', '2025-09-01');
        $this->createEpisode('IA vocale', 'S01E02', '2025-10-01');
        $this->createEpisode('Énergie', 'S01E03', '2025-10-15');

        $this->client->jsonRequest('POST', '/api/episodes/search', ['title' => 'ia', 'dateFrom' => '2025-10-01']);

        $page = $this->responseData();
        self::assertSame(['S01E02'], array_column($page['items'], 'shortTitle'));
        self::assertSame(1, $page['total']);
    }

    public function testItReturnsTheRequestedPage(): void
    {
        $this->createEpisode('Épisode 1', 'S01E01', '2025-09-01');
        $this->createEpisode('Épisode 2', 'S01E02', '2025-10-01');
        $this->createEpisode('Épisode 3', 'S01E03', '2025-11-01');

        $this->client->jsonRequest('POST', '/api/episodes/search', ['page' => 2, 'limit' => 2]);

        self::assertResponseIsSuccessful();
        $page = $this->responseData();
        self::assertSame(2, $page['page']);
        self::assertSame(2, $page['limit']);
        self::assertSame(3, $page['total']);
        self::assertSame(['S01E01'], array_column($page['items'], 'shortTitle'));
    }

    /**
     * @param array<string, mixed> $criteria
     */
    #[DataProvider('invalidCriteria')]
    public function testInvalidCriteriaAreRejected(array $criteria): void
    {
        $this->client->jsonRequest('POST', '/api/episodes/search', $criteria);

        self::assertResponseStatusCodeSame(422);
    }

    /**
     * @return iterable<string, array{array<string, mixed>}>
     */
    public static function invalidCriteria(): iterable
    {
        yield 'more than 50 items per page' => [['limit' => 51]];
        yield 'no item per page' => [['limit' => 0]];
        yield 'page 0' => [['page' => 0]];
        yield 'page whose offset does not fit in an integer' => [['page' => 9_000_000_000_000_000_000]];
        yield 'title too short' => [['title' => 'a']];
        yield 'title made of spaces' => [['title' => '  ']];
        yield 'title of one letter between spaces' => [['title' => ' a ']];
        yield 'title too long' => [['title' => str_repeat('a', 256)]];
        yield 'date that is not a date' => [['dateFrom' => 'hier']];
        yield 'date with a time' => [['dateFrom' => '2025-10-01T10:00:00+00:00']];
        yield 'end date before the start date' => [['dateFrom' => '2025-10-02', 'dateTo' => '2025-10-01']];
    }

    public function testThereIsNoListWithGet(): void
    {
        $this->client->request('GET', '/api/episodes');

        self::assertResponseStatusCodeSame(404);
    }

    private function createEpisode(
        string $title,
        string $shortTitle,
        string $date,
        ?Podcast $podcast = null,
        ?string $youtubeUrl = null,
    ): Episode {
        $attributes = [
            'podcast' => $podcast ?? PodcastFactory::new(),
            'title' => $title,
            'shortTitle' => $shortTitle,
            'slug' => strtolower($shortTitle),
            'date' => new DateTimeImmutable($date),
            'location' => null,
        ];
        if (null !== $youtubeUrl) {
            $attributes['youtubeUrl'] = $youtubeUrl;
        }

        return EpisodeFactory::createOne($attributes);
    }

    /**
     * @return array{items: list<array<string, mixed>>, page: int, limit: int, total: int}
     */
    private function responseData(): array
    {
        /** @var array{items: list<array<string, mixed>>, page: int, limit: int, total: int} */
        return json_decode((string) $this->client->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR);
    }
}
