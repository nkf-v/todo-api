<?php

namespace App\Application\UseCases\Todo;

use App\Application\UseCases\Todo\Dto\GetTodoParams;
use App\Application\UseCases\Todo\Dto\UpdateTodoParams;
use App\Application\UseCases\Todo\Exceptions\FailedUpdateTodoException;
use App\Application\UseCases\Todo\Exceptions\NotFoundTodoException;
use App\Application\UseCases\Todo\Exceptions\NothingUpdateTodoException;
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
     * @throws NothingUpdateTodoException
     * @throws NotFoundTodoException
     * @throws FailedUpdateTodoException
     */
    public function execute(UpdateTodoParams $params): Todo
    {
        if ($params->title == null && $params->isCompleted === null) {
            $this->logger->warning(
                message: 'Nothing update to todo',
                context: [
                    'action' => Actions::Update,
                    'params' => [
                        'id' => $params->id,
                        'user_id' => $params->userId,
                        'title' => $params->title,
                        'is_completed' => $params->isCompleted,
                    ],
                ],
            );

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
            $this->logger->error(
                message: 'Failed update todo',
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
