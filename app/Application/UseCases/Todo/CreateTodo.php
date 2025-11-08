<?php

namespace App\Application\UseCases\Todo;

use App\Application\UseCases\Todo\Dto\CreateTodoParams;
use App\Application\UseCases\Todo\Exceptions\FailedCreateTodoException;
use App\Domain\Repositories\Exceptions\FailedSaveTodoException;
use App\Domain\Repositories\TodoRepositoryInterface;
use App\Models\Todo;

class CreateTodo
{
    public function __construct(
        private readonly TodoRepositoryInterface $todoRepository,
    ) {
    }

    /**
     * @throws FailedCreateTodoException
     */
    public function execute(CreateTodoParams $params): Todo
    {
        $todo = new Todo();
        $todo->title = $params->title;
        $todo->user_id = $params->userId;
        $todo->is_completed = $params->isCompleted;

        try {
            $this->todoRepository->save($todo);
        } catch (FailedSaveTodoException $e) {
            throw new FailedCreateTodoException(previous: $e);
        }

        return $todo;
    }
}
