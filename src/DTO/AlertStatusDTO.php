<?php

declare(strict_types=1);

namespace App\DTO;

use App\Entity\AlertStatus;
use Symfony\Component\Validator\Constraints as Assert;

final class AlertStatusDTO
{
    public function __construct(
        #[Assert\NotNull]
        public readonly AlertStatus $status,
        public readonly ?string $comment = null,
    ) {}
}
