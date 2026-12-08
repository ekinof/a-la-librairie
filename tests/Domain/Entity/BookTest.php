<?php

declare(strict_types=1);

namespace App\Tests\Domain\Entity;

use App\Domain\Entity\Book;
use PHPUnit\Framework\TestCase;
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
}
