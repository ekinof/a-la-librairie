<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Http\Controller\Book;

use App\Domain\Entity\Book;
use App\Domain\Entity\Episode;
use App\Tests\Foundry\Factory\BookFactory;
use App\Tests\Foundry\Factory\EpisodeFactory;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Zenstruck\Foundry\Test\Factories;

final class SearchBooksActionTest extends WebTestCase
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

    public function testItReturnsTheCitedBooksWithTheirEpisodesTheMostRecentlyCitedFirst(): void
    {
        $furtifs = $this->createBook('Les Furtifs', 'Alain Damasio', '9782370490742');
        $rifkin = $this->createBook("L'Âge de l'accès", 'Jeremy Rifkin');
        $this->createBook('Jamais cité', 'Personne');
        $this->createEpisode('S01E02', '2025-12-19', [$rifkin]);
        $s01e04 = $this->createEpisode('S01E04', '2026-01-13', [$furtifs, $rifkin]);
        $this->entityManager->flush();
        $this->entityManager->clear();

        $this->client->request('POST', '/api/books/search');

        self::assertResponseIsSuccessful();
        $page = $this->responseData();
        self::assertSame(2, $page['total']);
        // Both books are cited last by S01E04, so the title decides.
        self::assertSame(["L'Âge de l'accès", 'Les Furtifs'], array_column($page['items'], 'title'));
        self::assertSame([
            'id' => $furtifs->getId()->toRfc4122(),
            'title' => 'Les Furtifs',
            'author' => 'Alain Damasio',
            'isbn' => '9782370490742',
            'episodes' => [
                [
                    'id' => $s01e04->getId()->toRfc4122(),
                    'title' => 'Épisode S01E04',
                    'shortTitle' => 'S01E04',
                    'slug' => 's01e04',
                    'date' => '2026-01-13',
                    'podcast' => $s01e04->getPodcast()->getName(),
                ],
            ],
        ], $page['items'][1]);
        self::assertSame(['S01E04', 'S01E02'], array_column($page['items'][0]['episodes'], 'shortTitle'));
    }

    public function testTheDateOfTheLastEpisodeDecidesTheOrder(): void
    {
        $old = $this->createBook('Un livre ancien', 'Auteur A');
        $recent = $this->createBook('Un livre récent', 'Auteur B');
        $this->createEpisode('S01E01', '2025-09-01', [$old]);
        $this->createEpisode('S01E02', '2025-10-01', [$recent]);
        $this->createEpisode('S01E03', '2025-11-01', [$old]);
        $this->entityManager->flush();

        $this->client->request('POST', '/api/books/search');

        self::assertSame(['Un livre ancien', 'Un livre récent'], array_column($this->responseData()['items'], 'title'));
    }

    public function testDeletedBooksAndDeletedEpisodesAreLeftOut(): void
    {
        $deletedBook = $this->createBook('Un livre supprimé', 'Auteur A');
        $citedByADeletedEpisode = $this->createBook('Cité par un épisode supprimé', 'Auteur B');
        $citedTwice = $this->createBook('Cité deux fois', 'Auteur C');
        $this->createEpisode('S01E01', '2025-09-01', [$deletedBook, $citedTwice]);
        $deletedEpisode = $this->createEpisode('S01E02', '2025-10-01', [$citedByADeletedEpisode, $citedTwice]);
        $deletedBook->delete(new DateTimeImmutable());
        $deletedEpisode->delete(new DateTimeImmutable());
        $this->entityManager->flush();

        $this->client->request('POST', '/api/books/search');

        $page = $this->responseData();
        self::assertSame(1, $page['total']);
        self::assertSame(['Cité deux fois'], array_column($page['items'], 'title'));
        self::assertSame(['S01E01'], array_column($page['items'][0]['episodes'], 'shortTitle'));
    }

    public function testItReturnsTheRequestedPage(): void
    {
        $this->createEpisode('S01E01', '2025-09-01', [$this->createBook('Livre 1', 'Auteur')]);
        $this->createEpisode('S01E02', '2025-10-01', [$this->createBook('Livre 2', 'Auteur')]);
        $this->createEpisode('S01E03', '2025-11-01', [$this->createBook('Livre 3', 'Auteur')]);
        $this->entityManager->flush();

        $this->client->jsonRequest('POST', '/api/books/search', ['page' => 2, 'limit' => 2]);

        $page = $this->responseData();
        self::assertSame(2, $page['page']);
        self::assertSame(2, $page['limit']);
        self::assertSame(3, $page['total']);
        self::assertSame(['Livre 1'], array_column($page['items'], 'title'));
    }

    /**
     * @param array<string, mixed> $criteria
     */
    #[DataProvider('invalidCriteria')]
    public function testInvalidCriteriaAreRejected(array $criteria): void
    {
        $this->client->jsonRequest('POST', '/api/books/search', $criteria);

        self::assertResponseStatusCodeSame(422);
    }

    /**
     * @return iterable<string, array{array<string, mixed>}>
     */
    public static function invalidCriteria(): iterable
    {
        yield 'more than 50 items per page' => [['limit' => 51]];
        yield 'page 0' => [['page' => 0]];
        yield 'page whose offset does not fit in an integer' => [['page' => 9_000_000_000_000_000_000]];
    }

    private function createBook(string $title, string $author, ?string $isbn = null): Book
    {
        return BookFactory::createOne(['title' => $title, 'author' => $author, 'isbn' => $isbn]);
    }

    /**
     * @param list<Book> $books
     */
    private function createEpisode(string $shortTitle, string $date, array $books): Episode
    {
        $episode = EpisodeFactory::createOne([
            'title' => 'Épisode ' . $shortTitle,
            'shortTitle' => $shortTitle,
            'slug' => strtolower($shortTitle),
            'date' => new DateTimeImmutable($date),
        ]);
        foreach ($books as $book) {
            $episode->addBook($book);
        }

        return $episode;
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
