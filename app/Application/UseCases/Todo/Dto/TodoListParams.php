<?php

namespace App\Application\UseCases\Todo\Dto;

readonly class TodoListParams
{
    public function __construct(
        public int $userId,
    ){
    }
}
