<?php

namespace App\Application\UseCases\Todo;

use App\Application\UseCases\Todo\Dto\GetTodoParams;
use App\Application\UseCases\Todo\Dto\UpdateTodoParams;
use App\Application\UseCases\Todo\Exceptions\FailedUpdateTodoException;
use App\Application\UseCases\Todo\Exceptions\NotFoundTodoException;
use App\Application\UseCases\Todo\Exceptions\NothingUpdateTodoException;
use App\Domain\Repositories\Exceptions\FailedSaveTodoException;
use App\Domain\Repositories\TodoRepositoryInterface;
use App\Models\Todo;

class UpdateTodo
{
    public function __construct(
        private readonly TodoRepositoryInterface $repository,
        private readonly GetTodo $getTodo,
    ) {
    }

    /**
     * @throws NothingUpdateTodoException
     * @throws NotFoundTodoException
     * @throws FailedUpdateTodoException
     */
    public function execute(UpdateTodoParams $params): Todo
    {
        if ($params->title == null && $params->isCompleted === null) {
            // TODO logs
            throw new NothingUpdateTodoException();
        }

        $todo = $this->getTodo->execute(new GetTodoParams(
            id: $params->id,
            userId: $params->userId,
        ));

        if ($params->isCompleted !== null) {
            $todo->is_completed = $params->isCompleted;
        }

        if ($params->title !== null) {
            $todo->title = $params->title;
        }

        try {
            $this->repository->save($todo);
        } catch (FailedSaveTodoException $e) {
            // TODO logs
            throw new FailedUpdateTodoException(previous: $e);
        }

        return $todo;
    }
}
