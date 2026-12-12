<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Import;

use App\Infrastructure\Import\Data\BookData;
use App\Infrastructure\Import\Data\EpisodeData;
use App\Infrastructure\Import\Data\SpeakerData;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class DataTest extends TestCase
{
    public function testTheIdsAreUniqueUuids(): void
    {
        $ids = array_column([...SpeakerData::ROWS, ...BookData::ROWS, ...EpisodeData::ROWS], 'id');

        foreach ($ids as $id) {
            self::assertTrue(Uuid::isValid($id), \sprintf('"%s" is not a UUID.', $id));
        }
        self::assertSame(array_unique($ids), $ids);
    }

    /**
     * @param list<string> $keys
     */
    #[DataProvider('provideTheKeys')]
    public function testTheKeysAreUnique(array $keys): void
    {
        self::assertSame(array_values(array_unique($keys)), $keys);
    }

    /**
     * @return iterable<string, array{list<string>}>
     */
    public static function provideTheKeys(): iterable
    {
        yield 'speaker names' => [array_map(static fn (array $row): string => $row['firstName'] . ' ' . $row['lastName'], SpeakerData::ROWS)];
        yield 'book ISBNs' => [array_column(BookData::ROWS, 'isbn')];
        yield 'episode slugs' => [array_column(EpisodeData::ROWS, 'slug')];
        yield 'episode short titles' => [array_column(EpisodeData::ROWS, 'shortTitle')];
    }
}
