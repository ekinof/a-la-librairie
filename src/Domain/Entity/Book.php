<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Contract\IdentifiableInterface;
use App\Domain\Contract\TimestampableInterface;
use App\Domain\Trait\TimestampTrait;
use App\Domain\Trait\UuidTrait;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

// The parentheses around the WHERE clause match what PostgreSQL returns, so that the schema
// diff stays empty: https://github.com/doctrine/dbal/issues/3780
#[ORM\Entity]
#[ORM\Table(name: 'books')]
#[ORM\UniqueConstraint(name: 'uniq_books_isbn', columns: ['isbn'], options: ['where' => '(deleted_at IS NULL)'])]
class Book implements IdentifiableInterface, TimestampableInterface
{
    use UuidTrait;
    use TimestampTrait;

    public function __construct(
        #[ORM\Column]
        private string $title,
        #[ORM\Column]
        private string $author,
        // The Isbn constraint accepts hyphens: the regex keeps one form per book, so that the
        // unique constraint on the column applies.
        #[ORM\Column(nullable: true)]
        #[Assert\Sequentially([
            new Assert\Regex('/^\d{13}$/', message: 'The ISBN must be 13 digits, without hyphens.'),
            new Assert\Isbn(type: Assert\Isbn::ISBN_13),
        ])]
        private ?string $isbn = null,
        ?Uuid $id = null,
    ) {
        $this->id = $id ?? Uuid::v7();
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getAuthor(): string
    {
        return $this->author;
    }

    public function getIsbn(): ?string
    {
        return $this->isbn;
    }

    public function update(string $title, string $author, ?string $isbn): void
    {
        $this->title = $title;
        $this->author = $author;
        $this->isbn = $isbn;
    }
}
