<?php

namespace App\Application\UseCases\Todo;

use App\Application\UseCases\Todo\Dto\CreateTodoParams;
use App\Application\UseCases\Todo\Exceptions\FailedCreateTodoException;
use App\Domain\Repositories\Exceptions\FailedSaveTodoException;
use App\Domain\Repositories\TodoRepositoryInterface;
use App\Domain\Todo\Enums\Actions;
use App\Domain\Todo\Enums\Priority;
use App\Models\Todo;
use DateTimeInterface;
use Psr\Log\LoggerInterface;

class CreateTodo
{
    public function __construct(
        private readonly TodoRepositoryInterface $repository,
        private readonly LoggerInterface         $logger,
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
        $todo->priority = $params->priority ?? Priority::Medium;
        $todo->description = $params->description;
        $todo->deadline = $params->deadline;

        try {
            $this->repository->save($todo);
        } catch (FailedSaveTodoException $e) {
            $this->logger->error(
                message: 'Failed create todo',
                context: [
                    'action' => Actions::Create,
                    'params' => [
                        'user_id' => $params->userId,
                        'title' => $params->title,
                        'is_completed' => $params->isCompleted,
                        'priority' => $params->priority?->value,
                        'description' => $params->description,
                        'deadline' => $params->deadline?->format(DateTimeInterface::ISO8601_EXPANDED),
                    ],
                    'exception' => $e,
                ],
            );

            throw new FailedCreateTodoException(
                message: 'Failed create todo',
                previous: $e,
            );
        }

        $this->logger->info(
            message: 'Todo create success',
            context: ['id' => $todo->id, 'action' => Actions::Create],
        );

        return $todo;
    }
}
