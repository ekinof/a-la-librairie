<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Persistence\Doctrine\Migrations;

use App\Infrastructure\Import\Data\BookData;
use App\Infrastructure\Import\Data\EpisodeData;
use App\Infrastructure\Import\Data\SpeakerData;
use App\Infrastructure\Import\DataImporter;
use App\Infrastructure\Persistence\Doctrine\Migrations\Version20261212120000;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use Psr\Log\NullLogger;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class Version20261212120000Test extends KernelTestCase
{
    private const string SLUG = 'le-monde-en-pls-a-cause-du-code';
    private const string ISBN = '9782707132901';

    private Connection $connection;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->connection = self::getContainer()->get(Connection::class);
        $this->connection->beginTransaction();
    }

    protected function tearDown(): void
    {
        $this->connection->rollBack();
        parent::tearDown();
    }

    public function testItGivesTheRowsOfTheOldSqlScriptTheIdsOfTheData(): void
    {
        $this->insertRowsLikeTheOldSqlScript();

        $this->migrate();

        $episodeId = $this->dataId(EpisodeData::ROWS, 'slug', self::SLUG);
        $bookId = $this->dataId(BookData::ROWS, 'isbn', self::ISBN);
        $speakerId = $this->dataId(SpeakerData::ROWS, 'lastName', 'Kempf');
        self::assertSame($episodeId, $this->connection->fetchOne('SELECT id FROM episodes WHERE slug = ?', [self::SLUG]));
        self::assertSame($bookId, $this->connection->fetchOne('SELECT id FROM books WHERE isbn = ?', [self::ISBN]));
        self::assertSame($speakerId, $this->connection->fetchOne("SELECT id FROM speakers WHERE last_name = 'Kempf'"));
        self::assertSame([$speakerId], $this->connection->fetchFirstColumn('SELECT speaker_id FROM episode_speakers WHERE episode_id = ?', [$episodeId]));
        self::assertSame([$bookId], $this->connection->fetchFirstColumn('SELECT book_id FROM episode_books WHERE episode_id = ?', [$episodeId]));
    }

    public function testTheImportThenFindsTheRows(): void
    {
        $this->insertRowsLikeTheOldSqlScript();
        $this->migrate();

        $report = self::getContainer()->get(DataImporter::class)
            ->import(SpeakerData::ROWS, BookData::ROWS, EpisodeData::ROWS);

        self::assertSame(\count(SpeakerData::ROWS) - 1, $report->counts['speakers']['created']);
        self::assertSame(\count(BookData::ROWS) - 1, $report->counts['books']['created']);
        self::assertSame(\count(EpisodeData::ROWS) - 1, $report->counts['episodes']['created']);
    }

    public function testItChangesNothingOnAnEmptyDatabase(): void
    {
        $this->migrate();

        self::assertSame(0, $this->connection->fetchOne('SELECT COUNT(*) FROM episodes'));
    }

    private function insertRowsLikeTheOldSqlScript(): void
    {
        $this->connection->executeStatement(<<<'SQL'
            INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at)
            VALUES (gen_random_uuid(), 'Jean-Baptiste', 'Kempf', 'owner', '@jbkempf', now(), now());
            INSERT INTO episodes (id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
            VALUES (gen_random_uuid(), 'Le monde en PLS', 'S01E02', 'le-monde-en-pls-a-cause-du-code', 'https://www.youtube.com/watch?v=J9CWp5AQz5E', '2025-12-19', 'Néon Noir', now(), now());
            INSERT INTO books (id, title, author, isbn, tags, created_at, updated_at)
            VALUES (gen_random_uuid(), 'L''Âge de l''accès', 'Jeremy Rifkin', '9782707132901', '[]', now(), now());
            INSERT INTO episode_speakers (episode_id, speaker_id) SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s;
            INSERT INTO episode_books (episode_id, book_id) SELECT e.id, b.id FROM episodes e CROSS JOIN books b;
            SQL);
    }

    private function migrate(): void
    {
        $migration = new Version20261212120000($this->connection, new NullLogger());
        $migration->up(new Schema());
        foreach ($migration->getSql() as $query) {
            $this->connection->executeStatement($query->getStatement(), $query->getParameters(), $query->getTypes());
        }
    }

    /**
     * @param list<array<string, mixed>> $rows
     */
    private function dataId(array $rows, string $key, string $value): string
    {
        foreach ($rows as $row) {
            if ($row[$key] === $value) {
                return $row['id'];
            }
        }
        self::fail(\sprintf('No row has %s "%s".', $key, $value));
    }
}
