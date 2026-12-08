<?php

declare(strict_types=1);

namespace App\Tests\Domain\Entity;

use App\Domain\Entity\Book;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class BookValidationTest extends KernelTestCase
{
    public function testAnIsbn13IsValid(): void
    {
        self::assertCount(0, $this->validate(new Book('Les Furtifs', 'Alain Damasio', '9782072847929')));
    }

    public function testABookWithoutIsbnIsValid(): void
    {
        self::assertCount(0, $this->validate(new Book('Les Furtifs', 'Alain Damasio')));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalidIsbns(): iterable
    {
        yield 'ISBN-10' => ['2072847923'];
        yield 'ISBN-13 with hyphens' => ['978-2-07-284792-9'];
        yield 'wrong check digit' => ['9782072847920'];
    }

    #[DataProvider('invalidIsbns')]
    public function testOtherIsbnFormatsAreInvalid(string $isbn): void
    {
        $violations = $this->validate(new Book('Les Furtifs', 'Alain Damasio', $isbn));

        self::assertCount(1, $violations);
        self::assertSame('isbn', $violations[0]->getPropertyPath());
    }

    private function validate(Book $book): ConstraintViolationListInterface
    {
        return self::getContainer()->get(ValidatorInterface::class)->validate($book);
    }
}
