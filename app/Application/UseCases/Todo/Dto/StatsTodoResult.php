<?php

namespace App\Application\UseCases\Todo\Dto;

readonly class StatsTodoResult
{
    public function __construct(
        public int $total,
        public int $completed,
        public int $pending,
        public int $overdue,

        /**
         * @var array<string, int>
         */
        public array $byPriority,
    ) {
    }
}
