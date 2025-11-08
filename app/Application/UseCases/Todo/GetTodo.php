<?php

namespace App\Application\UseCases\Todo;

use App\Application\UseCases\Todo\Dto\GetTodoParams;
use App\Application\UseCases\Todo\Exceptions\NotFoundTodoException;
use App\Domain\Repositories\TodoRepositoryInterface;
use App\Models\Todo;

class GetTodo
{
    public function __construct(
        private readonly TodoRepositoryInterface $todoRepository,
    ) {
    }

    /**
     * @throws NotFoundTodoException
     */
    public function execute(GetTodoParams $params): Todo
    {
        $todo = $this->todoRepository->getById($params->id);

        if (
            $todo === null
            || $todo->user_id !== $params->userId
        ) {
            throw new NotFoundTodoException();
        }

        return $todo;
    }
}
