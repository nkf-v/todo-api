<?php

namespace App\Application\UseCases\Todo\Dto;

readonly class GetTodoParams
{
    public function __construct(
        public int $id,
        public int $userId,
    ) {
    }
}
