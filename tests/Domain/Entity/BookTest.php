<?php

declare(strict_types=1);

namespace App\Tests\Domain\Entity;

use App\Domain\Entity\Book;
use App\Domain\Enum\BookTagEnum;
use App\Domain\Enum\BookTypeEnum;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Uid\UuidV7;

final class BookTest extends TestCase
{
    public function testItHasAUuidV7(): void
    {
        $book = new Book('Le Nom de la rose', 'Umberto Eco', '9782253033134');

        self::assertInstanceOf(UuidV7::class, $book->getId());
    }

    public function testItKeepsItsProperties(): void
    {
        $book = new Book('Le Nom de la rose', 'Umberto Eco', '9782253033134');

        self::assertSame('Le Nom de la rose', $book->getTitle());
        self::assertSame('Umberto Eco', $book->getAuthor());
        self::assertSame('9782253033134', $book->getIsbn());
    }

    public function testTheIsbnIsOptional(): void
    {
        $book = new Book('Le Nom de la rose', 'Umberto Eco');

        self::assertNull($book->getIsbn());
    }

    public function testTheTypeAndTheTagsAreOptional(): void
    {
        $book = new Book('Le Nom de la rose', 'Umberto Eco');

        self::assertNull($book->getType());
        self::assertSame([], $book->getTags());
    }

    public function testUpdateChangesTheProperties(): void
    {
        $book = new Book('Le Nom de la rose', 'Umberto Eco', '9782253033134');

        $book->update('Il nome della rosa', 'U. Eco', '9788845278655', BookTypeEnum::ESSAY, [BookTagEnum::PHILOSOPHY]);

        self::assertSame('Il nome della rosa', $book->getTitle());
        self::assertSame('U. Eco', $book->getAuthor());
        self::assertSame('9788845278655', $book->getIsbn());
        self::assertSame(BookTypeEnum::ESSAY, $book->getType());
        self::assertSame([BookTagEnum::PHILOSOPHY], $book->getTags());
    }

    public function testItKeepsAGivenId(): void
    {
        $id = Uuid::fromString('0193a2b4-0000-7000-8000-000000000001');

        self::assertSame($id, new Book('Le Nom de la rose', 'Umberto Eco', id: $id)->getId());
    }
}
