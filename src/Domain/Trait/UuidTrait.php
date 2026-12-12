<?php

declare(strict_types=1);

namespace App\Domain\Trait;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

/**
 * The class that uses this trait implements IdentifiableInterface
 * and sets the id in its constructor: the given id, or Uuid::v7().
 */
trait UuidTrait
{
    #[ORM\Id]
    #[ORM\Column(type: 'uuid')]
    private Uuid $id;

    public function getId(): Uuid
    {
        return $this->id;
    }
}
