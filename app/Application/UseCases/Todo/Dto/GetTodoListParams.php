<?php

namespace App\Application\UseCases\Todo\Dto;

use App\Application\Queries\Enums\DeadlineValues;
use App\Application\Queries\Enums\OrderValues;
use App\Application\Queries\Enums\SortValues;
use App\Application\Queries\Enums\StatusValues;
use App\Domain\Todo\Enums\Priority;

readonly class GetTodoListParams
{
    public function __construct(
        public int $userId,
        public ?StatusValues $status,

        /**
         * @var Priority[]
         */
        public array $priority,
        public ?DeadlineValues $deadline,
        public ?string $search,

        /**
         * @var SortValues[]
         */
        public array $sorts,

        /**
         * @var OrderValues[]
         */
        public array $orders,
    ){
    }
}
