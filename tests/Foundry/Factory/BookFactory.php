<?php

declare(strict_types=1);

namespace App\Tests\Foundry\Factory;

use App\Domain\Entity\Book;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Book>
 */
final class BookFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return Book::class;
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaults(): array
    {
        return [
            'title' => rtrim(self::faker()->sentence(4), '.'),
            'author' => self::faker()->name(),
            'isbn' => self::faker()->optional(0.8)->passthrough(self::faker()->unique()->isbn13()),
        ];
    }
}
