<?php

declare(strict_types=1);

namespace App\Tests\Domain\Entity;

use App\Domain\Entity\Speaker;
use App\Domain\Enum\SpeakerRoleEnum;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\UuidV7;

final class SpeakerTest extends TestCase
{
    public function testItHasAUuidV7(): void
    {
        $speaker = new Speaker('Jane', 'Doe', SpeakerRoleEnum::GUEST);

        self::assertInstanceOf(UuidV7::class, $speaker->getId());
    }

    public function testTheHandleIsOptional(): void
    {
        $speaker = new Speaker('Jane', 'Doe', SpeakerRoleEnum::GUEST);

        self::assertNull($speaker->getHandle());
    }

    public function testItKeepsItsProperties(): void
    {
        $speaker = new Speaker('Jane', 'Doe', SpeakerRoleEnum::OWNER, '@janedoe');

        self::assertSame('Jane', $speaker->getFirstName());
        self::assertSame('Doe', $speaker->getLastName());
        self::assertSame(SpeakerRoleEnum::OWNER, $speaker->getRole());
        self::assertSame('@janedoe', $speaker->getHandle());
    }

    public function testUpdateChangesTheProperties(): void
    {
        $speaker = new Speaker('Jane', 'Doe', SpeakerRoleEnum::GUEST);

        $speaker->update('Janet', 'Doherty', SpeakerRoleEnum::OWNER, '@jane');

        self::assertSame('Janet', $speaker->getFirstName());
        self::assertSame('Doherty', $speaker->getLastName());
        self::assertSame(SpeakerRoleEnum::OWNER, $speaker->getRole());
        self::assertSame('@jane', $speaker->getHandle());
    }
}
