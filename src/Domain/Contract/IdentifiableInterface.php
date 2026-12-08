<?php

declare(strict_types=1);

namespace App\Domain\Contract;

use Symfony\Component\Uid\Uuid;

/**
 * UuidTrait provides the method.
 */
interface IdentifiableInterface
{
    public function getId(): Uuid;
}
