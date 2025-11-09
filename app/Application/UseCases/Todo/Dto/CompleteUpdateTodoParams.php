<?php

namespace App\Application\UseCases\Todo\Dto;

use App\Domain\Todo\Enums\Priority;
use Carbon\CarbonImmutable;

readonly class CompleteUpdateTodoParams
{
    public function __construct(
        public string $id,
        public int $userId,
        public string $title,
        public bool $isCompleted,
        public ?string $description,
        public Priority $priority,
        public ?CarbonImmutable $deadline,
    ) {
    }
}
