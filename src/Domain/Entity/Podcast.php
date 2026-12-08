<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Contract\IdentifiableInterface;
use App\Domain\Contract\TimestampableInterface;
use App\Domain\Trait\TimestampTrait;
use App\Domain\Trait\UuidTrait;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity]
#[ORM\Table(name: 'podcasts')]
class Podcast implements IdentifiableInterface, TimestampableInterface
{
    use UuidTrait;
    use TimestampTrait;

    public function __construct(
        #[ORM\Column]
        private string $name,
        #[ORM\Column]
        private string $youtubeUrl,
    ) {
        $this->id = Uuid::v7();
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getYoutubeUrl(): string
    {
        return $this->youtubeUrl;
    }
}
