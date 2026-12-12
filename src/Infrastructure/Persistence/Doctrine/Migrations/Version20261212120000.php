<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Migrations;

use App\Infrastructure\Import\Data\BookData;
use App\Infrastructure\Import\Data\EpisodeData;
use App\Infrastructure\Import\Data\SpeakerData;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * The old scripts/import.sql created the rows with random ids, and app:data:import finds a row by
 * the id of the data. This migration gives these rows the ids of the data, found by a natural key:
 * the full name of a speaker, the ISBN of a book and the slug of an episode.
 * It changes nothing in a database that app:data:import filled, or in an empty one.
 *
 * The foreign keys don't cascade the updates, so the migration drops them and creates them again.
 */
final class Version20261212120000 extends AbstractMigration
{
    private const array FOREIGN_KEYS = [
        ['episode_speakers', 'FK_E846326C362B62A0', 'FOREIGN KEY (episode_id) REFERENCES episodes (id) ON DELETE CASCADE'],
        ['episode_speakers', 'FK_E846326CD04A0F27', 'FOREIGN KEY (speaker_id) REFERENCES speakers (id) ON DELETE CASCADE'],
        ['episode_books', 'FK_7111DCC6362B62A0', 'FOREIGN KEY (episode_id) REFERENCES episodes (id) ON DELETE CASCADE'],
        ['episode_books', 'FK_7111DCC616A2B381', 'FOREIGN KEY (book_id) REFERENCES books (id) ON DELETE CASCADE'],
    ];

    public function getDescription(): string
    {
        return 'Give the rows of the old SQL import script the ids of src/Infrastructure/Import/Data/';
    }

    public function up(Schema $schema): void
    {
        foreach (self::FOREIGN_KEYS as [$table, $name]) {
            $this->addSql(\sprintf('ALTER TABLE %s DROP CONSTRAINT %s', $table, $name));
        }

        $this->align(
            'speakers',
            ['first_name', 'last_name'],
            array_map(static fn (array $row): array => [$row['id'], $row['firstName'], $row['lastName']], SpeakerData::ROWS),
            ['episode_speakers' => 'speaker_id'],
        );
        $this->align(
            'books',
            ['isbn'],
            array_map(static fn (array $row): array => [$row['id'], $row['isbn']], BookData::ROWS),
            ['episode_books' => 'book_id'],
        );
        $this->align(
            'episodes',
            ['slug'],
            array_map(static fn (array $row): array => [$row['id'], $row['slug']], EpisodeData::ROWS),
            ['episode_speakers' => 'episode_id', 'episode_books' => 'episode_id'],
        );

        foreach (self::FOREIGN_KEYS as [$table, $name, $definition]) {
            $this->addSql(\sprintf('ALTER TABLE %s ADD CONSTRAINT %s %s', $table, $name, $definition));
        }
    }

    public function down(Schema $schema): void
    {
        $this->throwIrreversibleMigrationException('The old random ids are lost.');
    }

    /**
     * @param list<string>             $keys       the columns of the natural key
     * @param array<int, list<string>> $rows       the id, then the values of the natural key
     * @param array<string, string>    $references the columns that refer to the table, by table
     */
    private function align(string $table, array $keys, array $rows, array $references): void
    {
        $values = implode(', ', array_fill(0, \count($rows), '(' . implode(', ', array_fill(0, \count($keys) + 1, '?')) . ')'));
        $source = \sprintf('(VALUES %s) AS v(%s)', $values, implode(', ', ['id', ...$keys]));
        $match = implode(' AND ', [...array_map(static fn (string $key): string => \sprintf('t.%1$s = v.%1$s', $key), $keys), 't.deleted_at IS NULL']);
        $params = array_merge(...$rows);

        foreach ($references as $referencing => $column) {
            $this->addSql(\sprintf(
                'UPDATE %1$s r SET %2$s = CAST(v.id AS UUID) FROM %3$s t, %4$s WHERE r.%2$s = t.id AND %5$s',
                $referencing,
                $column,
                $table,
                $source,
                $match,
            ), $params);
        }
        $this->addSql(\sprintf('UPDATE %s t SET id = CAST(v.id AS UUID) FROM %s WHERE %s', $table, $source, $match), $params);
    }
}
