<?php

declare(strict_types=1);

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

final class RegisterDTO
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Email]
        public readonly string $email,

        #[Assert\NotBlank]
        #[Assert\Length(min: 8)]
        public readonly string $password,

        #[Assert\NotBlank]
        #[Assert\Length(max: 80)]
        public readonly string $displayName,

        #[Assert\NotBlank]
        public readonly string $tenantSlug,

        public readonly bool $consentGiven = false,
    ) {}
}
