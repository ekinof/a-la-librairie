<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Import;

use DateTimeImmutable;
use UnexpectedValueException;
use App\Domain\Entity\Book;
use App\Domain\Entity\Episode;
use App\Domain\Entity\Speaker;
use App\Domain\Entity\User;
use App\Domain\Enum\BookTagEnum;
use App\Domain\Enum\BookTypeEnum;
use App\Domain\Enum\SpeakerRoleEnum;
use App\Domain\Enum\UserRoleEnum;
use App\Infrastructure\Import\DataImporter;
use App\Infrastructure\Import\ImportReport;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class DataImporterTest extends KernelTestCase
{
    private const string SPEAKER_ID = '0193a2b4-0000-7000-8000-000000000011';
    private const string SLUG = 'episode-de-test';
    private const string EPISODE_ID = '0193a2b4-0000-7000-8000-000000000041';

    private EntityManagerInterface $entityManager;
    private DataImporter $importer;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $this->importer = self::getContainer()->get(DataImporter::class);
        $this->entityManager->getConnection()->beginTransaction();
    }

    protected function tearDown(): void
    {
        $this->entityManager->getConnection()->rollBack();
        parent::tearDown();
    }

    public function testItCreatesTheEntitiesAndTheLinks(): void
    {
        $report = $this->import($this->data());

        self::assertSame([
            'speakers' => ['created' => 2, 'updated' => 0],
            'books' => ['created' => 2, 'updated' => 0],
            'episodes' => ['created' => 1, 'updated' => 0],
        ], $report->counts);

        $episode = $this->findEpisode();
        self::assertSame(self::EPISODE_ID, $episode->getId()->toRfc4122());
        self::assertSame('Épisode de test', $episode->getTitle());
        self::assertEquals(new DateTimeImmutable('2026-12-01'), $episode->getDate());
        self::assertCount(2, $episode->getSpeakers());
        self::assertCount(2, $episode->getBooks());
    }

    public function testASecondImportChangesNothing(): void
    {
        $this->import($this->data());
        $updatedAt = $this->findEpisode()->getUpdatedAt();

        $report = $this->import($this->data());

        self::assertFalse($report->hasChanges());
        self::assertEquals($updatedAt, $this->findEpisode()->getUpdatedAt());
    }

    public function testItUpdatesAChangedEpisode(): void
    {
        $this->import($this->data());

        $data = $this->data();
        $data['episodes'][0]['title'] = 'Nouveau titre';
        $report = $this->import($data);

        self::assertSame(['created' => 0, 'updated' => 1], $report->counts['episodes']);
        self::assertSame(['created' => 0, 'updated' => 0], $report->counts['books']);
        self::assertSame('Nouveau titre', $this->findEpisode()->getTitle());
    }

    public function testItSetsTheTypeAndTheTagsOfABook(): void
    {
        $this->import($this->data());

        $book = $this->findBook('9782253033134');
        self::assertSame(BookTypeEnum::ESSAY, $book->getType());
        self::assertSame([BookTagEnum::PHILOSOPHY, BookTagEnum::LANGUAGE], $book->getTags());
    }

    public function testItUpdatesTheTagsOfABook(): void
    {
        $this->import($this->data());

        $data = $this->data();
        $data['books'][0]['tags'] = [BookTagEnum::LANGUAGE];
        $report = $this->import($data);

        self::assertSame(['created' => 0, 'updated' => 1], $report->counts['books']);
        self::assertSame([BookTagEnum::LANGUAGE], $this->findBook('9782253033134')->getTags());
    }

    public function testItUpdatesTheSlugOfTheSameEpisode(): void
    {
        $this->import($this->data());

        $data = $this->data();
        $data['episodes'][0]['slug'] = 'nouveau-slug';
        $data['books'][1]['isbn'] = '9782070360420';
        $data['episodes'][0]['books'] = ['9782253033134', '9782070360420'];
        $report = $this->import($data);

        self::assertSame(['created' => 0, 'updated' => 1], $report->counts['episodes']);
        self::assertSame(['created' => 0, 'updated' => 1], $report->counts['books']);
        $episode = $this->entityManager->find(Episode::class, self::EPISODE_ID);
        self::assertInstanceOf(Episode::class, $episode);
        self::assertSame('nouveau-slug', $episode->getSlug());
        self::assertCount(2, $episode->getBooks());
    }

    public function testANewBookCanTakeTheIsbnOfAnExistingBook(): void
    {
        $this->import($this->data());

        // Doctrine runs the INSERTs before the UPDATEs: the new book must wait for the old one to free the ISBN.
        $data = $this->data();
        $data['books'][1]['isbn'] = '9782070360420';
        $data['books'][] = ['id' => '0193a2b4-0000-7000-8000-000000000023', 'title' => 'La Peste', 'author' => 'Albert Camus', 'isbn' => '9782070360024', 'type' => BookTypeEnum::ESSAY, 'tags' => []];
        $data['episodes'][0]['books'] = ['9782253033134', '9782070360420', '9782070360024'];
        $report = $this->import($data);

        self::assertSame(['created' => 1, 'updated' => 1], $report->counts['books']);
        $book = $this->entityManager->getRepository(Book::class)->findOneBy(['isbn' => '9782070360024']);
        self::assertInstanceOf(Book::class, $book);
        self::assertSame('La Peste', $book->getTitle());
        self::assertCount(3, $this->findEpisode()->getBooks());
    }

    public function testItIgnoresTheOtherPendingEntities(): void
    {
        $this->entityManager->persist(new User('import@example.com', 'hash', UserRoleEnum::ADMIN));

        $report = $this->importer->import(...$this->data());

        self::assertSame([
            'speakers' => ['created' => 2, 'updated' => 0],
            'books' => ['created' => 2, 'updated' => 0],
            'episodes' => ['created' => 1, 'updated' => 0],
        ], $report->counts);
    }

    public function testItRemovesTheLinksThatAreNotInTheData(): void
    {
        $this->import($this->data());

        $data = $this->data();
        $data['episodes'][0]['books'] = ['9782253033134'];
        $data['episodes'][0]['speakers'] = ['Jane Doe'];
        $report = $this->import($data);

        self::assertSame(['created' => 0, 'updated' => 1], $report->counts['episodes']);
        $episode = $this->findEpisode();
        self::assertSame(['9782253033134'], $episode->getBooks()->map(static fn (Book $book): ?string => $book->getIsbn())->getValues());
        self::assertSame(['Jane'], $episode->getSpeakers()->map(static fn (Speaker $speaker): string => $speaker->getFirstName())->getValues());
        self::assertNotNull($this->entityManager->getRepository(Book::class)->findOneBy(['isbn' => '9782070360024']));
    }

    public function testADryRunWritesNothing(): void
    {
        $report = $this->importer->preview(...$this->data());

        self::assertTrue($report->hasChanges());
        self::assertNull($this->entityManager->find(Speaker::class, self::SPEAKER_ID));
    }

    public function testAnUnknownSpeakerStopsTheImport(): void
    {
        $data = $this->data();
        $data['episodes'][0]['speakers'][] = 'John Unknown';

        try {
            $this->import($data);
            self::fail('The import accepted an unknown speaker.');
        } catch (UnexpectedValueException $exception) {
            self::assertStringContainsString('John Unknown', $exception->getMessage());
        }

        $this->entityManager->clear();
        self::assertNull($this->entityManager->find(Speaker::class, self::SPEAKER_ID));
    }

    public function testAnInvalidIsbnStopsTheImport(): void
    {
        $data = $this->data();
        $data['books'][0]['isbn'] = '978-2253033134';
        $data['episodes'][0]['books'] = ['978-2253033134'];

        $this->expectException(UnexpectedValueException::class);
        $this->expectExceptionMessage('978-2253033134');

        $this->import($data);
    }

    public function testADeletedEpisodeStaysDeleted(): void
    {
        $this->import($this->data());
        $this->findEpisode()->delete(new DateTimeImmutable());
        $this->entityManager->flush();
        $this->entityManager->clear();

        $data = $this->data();
        $data['episodes'][0]['title'] = 'Nouveau titre';
        $data['episodes'][0]['books'] = ['9782253033134'];
        $report = $this->import($data);

        self::assertFalse($report->hasChanges());
        self::assertSame(['episodes ' . self::EPISODE_ID], $report->deleted);
        $episode = $this->entityManager->find(Episode::class, self::EPISODE_ID);
        self::assertInstanceOf(Episode::class, $episode);
        self::assertTrue($episode->isDeleted());
        self::assertSame('Épisode de test', $episode->getTitle());
        self::assertCount(2, $episode->getBooks());
    }

    /**
     * @param array<string, mixed> $data
     */
    private function import(array $data): ImportReport
    {
        // @phpstan-ignore argument.type
        $report = $this->importer->import(...$data);
        $this->entityManager->clear();

        return $report;
    }

    private function findEpisode(): Episode
    {
        $episode = $this->entityManager->getRepository(Episode::class)->findOneBy(['slug' => self::SLUG, 'deletedAt' => null]);
        self::assertInstanceOf(Episode::class, $episode);

        return $episode;
    }

    private function findBook(string $isbn): Book
    {
        $book = $this->entityManager->getRepository(Book::class)->findOneBy(['isbn' => $isbn]);
        self::assertInstanceOf(Book::class, $book);

        return $book;
    }

    /**
     * @return array{
     *     speakers: list<array{id: string, firstName: string, lastName: string, role: SpeakerRoleEnum, handle: ?string}>,
     *     books: list<array{id: string, title: string, author: string, isbn: string, type: BookTypeEnum, tags: list<BookTagEnum>}>,
     *     episodes: list<array{id: string, shortTitle: string, title: string, slug: string, youtubeUrl: string, date: string, location: ?string, speakers: list<string>, books: list<string>}>,
     * }
     */
    private function data(): array
    {
        return [
            'speakers' => [
                ['id' => self::SPEAKER_ID, 'firstName' => 'Jane', 'lastName' => 'Doe', 'role' => SpeakerRoleEnum::OWNER, 'handle' => '@jane'],
                ['id' => '0193a2b4-0000-7000-8000-000000000012', 'firstName' => 'John', 'lastName' => 'Smith', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
            ],
            'books' => [
                ['id' => '0193a2b4-0000-7000-8000-000000000021', 'title' => 'Le Nom de la rose', 'author' => 'Umberto Eco', 'isbn' => '9782253033134', 'type' => BookTypeEnum::ESSAY, 'tags' => [BookTagEnum::PHILOSOPHY, BookTagEnum::LANGUAGE]],
                ['id' => '0193a2b4-0000-7000-8000-000000000022', 'title' => "L'Étranger", 'author' => 'Albert Camus', 'isbn' => '9782070360024', 'type' => BookTypeEnum::ESSAY, 'tags' => [BookTagEnum::PHILOSOPHY]],
            ],
            'episodes' => [
                [
                    'id' => self::EPISODE_ID,
                    'shortTitle' => 'S99E01',
                    'title' => 'Épisode de test',
                    'slug' => self::SLUG,
                    'youtubeUrl' => 'https://www.youtube.com/watch?v=test',
                    'date' => '2026-12-01',
                    'location' => 'Paris',
                    'speakers' => ['Jane Doe', 'John Smith'],
                    'books' => ['9782253033134', '9782070360024'],
                ],
            ],
        ];
    }
}
