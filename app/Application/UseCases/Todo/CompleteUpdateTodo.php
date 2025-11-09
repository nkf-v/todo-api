<?php

namespace App\Application\UseCases\Todo;

use App\Application\UseCases\Todo\Dto\CompleteUpdateTodoParams;
use App\Application\UseCases\Todo\Dto\GetTodoParams;
use App\Application\UseCases\Todo\Dto\UpdateTodoParams;
use App\Application\UseCases\Todo\Exceptions\FailedCompleteUpdateTodoException;
use App\Application\UseCases\Todo\Exceptions\NotFoundTodoException;
use App\Domain\Repositories\Exceptions\FailedSaveTodoException;
use App\Domain\Repositories\TodoRepositoryInterface;
use App\Domain\Todo\Enums\Actions;
use App\Models\Todo;
use Psr\Log\LoggerInterface;

class CompleteUpdateTodo
{
    public function __construct(
        private readonly TodoRepositoryInterface $repository,
        private readonly GetTodo $getTodo,
        private readonly LoggerInterface $logger,
    ) {
    }

    /**
     * @throws NotFoundTodoException
     * @throws FailedCompleteUpdateTodoException
     */
    public function execute(CompleteUpdateTodoParams $params): Todo
    {
        $todo = $this->getTodo->execute(new GetTodoParams(
            id: $params->id,
            userId: $params->userId,
        ));

        $todo->title = $params->title;
        $todo->is_completed = $params->isCompleted;
        $todo->priority = $params->priority;
        $todo->description = $params->description;
        $todo->deadline = $params->deadline;

        try {
            $this->repository->save($todo);
        } catch (FailedSaveTodoException $e) {
            $this->logger->error(
                message: 'Failed complete update todo',
                context: [
                    'action' => Actions::Update,
                    'params' => [
                        'id' => $params->id,
                        'user_id' => $params->userId,
                        'title' => $params->title,
                        'is_completed' => $params->isCompleted,
                    ],
                    'exception' => $e,
                ],
            );

            throw new FailedCompleteUpdateTodoException(
                message: 'Failed complete update todo',
                previous: $e,
            );
        }

        $this->logger->info(
            message: 'Todo complete update success',
            context: ['id' => $todo->id, 'action' => Actions::Update],
        );

        return $todo;
    }
}
