<?php

namespace App\Application\UseCases\Todo\Dto;

readonly class UpdateTodoParams
{
    public function __construct(
        public string $id,
        public int $userId,
        public ?string $title,
        public ?bool $isCompleted,
    ) {
    }
}
