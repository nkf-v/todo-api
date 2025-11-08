<?php

namespace App\Application\UseCases\Todo;

use App\Application\UseCases\Todo\Dto\TodoListParams;
use App\Domain\Repositories\TodoRepositoryInterface;
use Illuminate\Support\Collection;

class GetTodoList
{
    public function __construct(
        private readonly TodoRepositoryInterface $todoRepository,
    ) {
    }

    public function execute(TodoListParams $params): Collection
    {
        return $this->todoRepository->getByUserId($params->userId);
    }
}
