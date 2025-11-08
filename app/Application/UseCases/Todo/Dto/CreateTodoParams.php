<?php

namespace App\Application\UseCases\Todo\Dto;

readonly class CreateTodoParams
{
    public function __construct(
        public int $userId,
        public string $title,
        public bool $isCompleted,
    ) {
    }
}
