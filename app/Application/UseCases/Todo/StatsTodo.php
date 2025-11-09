<?php

namespace App\Application\UseCases\Todo;

use App\Application\UseCases\Todo\Dto\StatsTodoResult;
use App\Application\UseCases\Todo\Dto\GetTodoListParams;
use App\Domain\Todo\Enums\Priority;
use Psr\Clock\ClockInterface;

class StatsTodo
{
    public function __construct(
        private readonly GetTodoList $getTodoList,
        private readonly ClockInterface $clock,
    ) {
    }

    public function execute(int $userId): StatsTodoResult
    {
        $todoList = $this->getTodoList->execute(new GetTodoListParams(
            userId: $userId,
            status: null,
            priority: [],
            deadline: null,
            search: null,
            sorts: [],
            orders: []
        ));

        $now = $this->clock->now();

        $total = $todoList->count();
        $completed = $todoList->where('is_completed', true)->count();
        $pending = $todoList->where('is_completed', false)->count();
        $overdue = $todoList->whereNotNull('deadline')->where('deadline', '<', $now)->count();
        $byPriority = [
            Priority::High->value => $todoList->where('priority', Priority::High)->count(),
            Priority::Medium->value => $todoList->where('priority', Priority::Medium)->count(),
            Priority::Low->value => $todoList->where('priority', Priority::Low)->count(),
        ];

        return new StatsTodoResult(
            total: $total,
            completed: $completed,
            pending: $pending,
            overdue: $overdue,
            byPriority: $byPriority,
        );
    }
}
