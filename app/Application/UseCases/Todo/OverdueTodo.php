<?php

namespace App\Application\UseCases\Todo;

use App\Application\Queries\Enums\DeadlineValues;
use App\Application\UseCases\Todo\Dto\GetTodoListParams;
use Illuminate\Support\Collection;

class OverdueTodo
{
    public function __construct(
        private readonly GetTodoList $getTodoList,
    ) {
    }

    public function execute(int $userId): Collection
    {
        return $this->getTodoList->execute(new GetTodoListParams(
            userId: $userId,
            status: null,
            priority: [],
            deadline: DeadlineValues::Overdue,
            search: null,
            sorts: [],
            orders: []
        ));
    }
}
