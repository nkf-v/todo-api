<?php

namespace App\Application\UseCases\Todo;

use App\Application\UseCases\Todo\Dto\GetTodoParams;
use App\Application\UseCases\Todo\Dto\UpdateTodoParams;
use App\Application\UseCases\Todo\Exceptions\FailedUpdateTodoException;
use App\Application\UseCases\Todo\Exceptions\NotFoundTodoException;
use App\Domain\Repositories\Exceptions\FailedSaveTodoException;
use App\Domain\Repositories\TodoRepositoryInterface;
use App\Domain\Todo\Enums\Actions;
use App\Models\Todo;
use Psr\Log\LoggerInterface;

class UpdateTodo
{
    public function __construct(
        private readonly TodoRepositoryInterface $repository,
        private readonly GetTodo $getTodo,
        private readonly LoggerInterface $logger,
    ) {
    }

    /**
     * @throws NotFoundTodoException
     * @throws FailedUpdateTodoException
     */
    public function execute(UpdateTodoParams $params): Todo
    {
        $todo = $this->getTodo->execute(new GetTodoParams(
            id: $params->id,
            userId: $params->userId,
        ));

        if ($params->title !== null) {
            $todo->title = $params->title;
        }

        if ($params->isCompleted !== null) {
            $todo->is_completed = $params->isCompleted;
        }

        if ($params->priority !== null) {
            $todo->priority = $params->priority;
        }

        if ($params->description !== null) {
            $todo->description = $params->description;
        }

        if ($params->deadline !== null) {
            $todo->deadline = $params->deadline;
        }

        try {
            $this->repository->save($todo);
        } catch (FailedSaveTodoException $e) {
            $this->logger->error(
                message: 'Failed update todo',
                context: [
                    'action' => Actions::Update,
                    'params' => [
                        'id' => $params->id,
                        'user_id' => $params->userId,
                        'title' => $params->title,
                        'is_completed' => $params->isCompleted,
                        'description' => $params->description,
                        'deadline' => $params->deadline,
                    ],
                    'exception' => $e,
                ],
            );

            throw new FailedUpdateTodoException(
                message: 'Failed update todo',
                previous: $e,
            );
        }

        $this->logger->info(
            message: 'Todo update success',
            context: ['id' => $todo->id, 'action' => Actions::Update],
        );

        return $todo;
    }
}
