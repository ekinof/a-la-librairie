<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Http\Controller\Book;

use App\Domain\Enum\BookTagEnum;
use App\Domain\Enum\BookTypeEnum;
use App\Tests\Foundry\Factory\BookFactory;
use App\Tests\Foundry\Factory\EpisodeFactory;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Zenstruck\Foundry\Test\Factories;

final class GetBookFiltersActionTest extends WebTestCase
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

    /**
     * @param array<string, mixed> $criteria
     * @param list<string>         $types
     * @param list<string>         $tags
     */
    #[DataProvider('criteria')]
    public function testItReturnsTheTypesAndTheTagsThatStillMatchABook(array $criteria, array $types, array $tags): void
    {
        $episode = EpisodeFactory::createOne();
        $books = [
            BookFactory::createOne(['type' => BookTypeEnum::SCIENCE_FICTION, 'tags' => [BookTagEnum::DYSTOPIA]]),
            BookFactory::createOne(['type' => BookTypeEnum::SCIENCE_FICTION, 'tags' => [BookTagEnum::SPACE, BookTagEnum::RESOURCES]]),
            BookFactory::createOne(['type' => BookTypeEnum::ESSAY, 'tags' => [BookTagEnum::LOW_TECH, BookTagEnum::RESOURCES]]),
            BookFactory::createOne(['type' => null, 'tags' => [BookTagEnum::WEB]]),
        ];
        // A deleted book counts no more than a book that no episode cites.
        $deleted = BookFactory::createOne(['type' => BookTypeEnum::HISTORY, 'tags' => [BookTagEnum::ENERGY]]);
        $deleted->delete(new DateTimeImmutable());
        BookFactory::createOne(['type' => BookTypeEnum::COMIC, 'tags' => [BookTagEnum::CHESS]]);
        foreach ([...$books, $deleted] as $book) {
            $episode->addBook($book);
        }
        $this->entityManager->flush();

        $this->client->jsonRequest('POST', '/api/books/filters', $criteria);

        self::assertResponseIsSuccessful();
        self::assertSame(
            ['types' => $types, 'tags' => $tags],
            json_decode((string) $this->client->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR),
        );
    }

    /**
     * @return iterable<string, array{array<string, mixed>, list<string>, list<string>}>
     */
    public static function criteria(): iterable
    {
        yield 'no filter' => [[], ['essay', 'science-fiction'], ['dystopia', 'low-tech', 'resources', 'space', 'web']];
        // The selected type does not restrict the types: another type replaces it.
        yield 'a type' => [['type' => 'science-fiction'], ['essay', 'science-fiction'], ['dystopia', 'resources', 'space']];
        yield 'a tag' => [['tags' => ['resources']], ['essay', 'science-fiction'], ['low-tech', 'resources', 'space']];
        yield 'a type and a tag' => [['type' => 'essay', 'tags' => ['resources']], ['essay', 'science-fiction'], ['low-tech', 'resources']];
        yield 'two tags' => [['tags' => ['resources', 'space']], ['science-fiction'], ['resources', 'space']];
    }

    public function testAnUnknownTagIsRejected(): void
    {
        $this->client->jsonRequest('POST', '/api/books/filters', ['tags' => ['cooking']]);

        self::assertResponseStatusCodeSame(422);
    }
}
