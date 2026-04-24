<?php

declare(strict_types=1);

namespace App\DTO;

final class AlertCreateDTO
{
    public function __construct(
        public string $title,
        public float $lat,
        public float $lng,
        public int $categoryId,
        public int $priorityLevel,
        public int $dangerLevel = 3,
        public ?string $description = null,
        public ?string $address = null,
        public array $images = [],
        public array $vocaux = [],
    ) {}
}
