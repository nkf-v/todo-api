<?php

namespace App\Application\UseCases\Todo\Dto;

readonly class DeleteTodoParams
{
    public function __construct(
        public int $id,
        public int $userId,
    ) {
    }
}
