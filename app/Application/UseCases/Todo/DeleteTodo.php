<?php

namespace App\Application\UseCases\Todo;

use App\Application\UseCases\Todo\Dto\DeleteTodoParams;
use App\Application\UseCases\Todo\Dto\GetTodoParams;
use App\Application\UseCases\Todo\Exceptions\FailedDeleteTodoException;
use App\Application\UseCases\Todo\Exceptions\NotFoundTodoException;
use App\Domain\Repositories\Exceptions\FailedDeleteTodoException as DomainFailedDeleteTodoException;
use App\Domain\Repositories\TodoRepositoryInterface;
use App\Domain\Todo\Enums\Actions;
use Psr\Log\LoggerInterface;

class DeleteTodo
{
    public function __construct(
        private readonly TodoRepositoryInterface $repository,
        private readonly GetTodo $getTodo,
        private readonly LoggerInterface $logger,
    ) {
    }

    /**
     * @throws NotFoundTodoException
     * @throws FailedDeleteTodoException
     */
    public function execute(DeleteTodoParams $params): void
    {
        $todo = $this->getTodo->execute(new GetTodoParams(
            id: $params->id,
            userId: $params->userId,
        ));

        try {
            $this->repository->delete($todo);
        } catch (DomainFailedDeleteTodoException $e) {
            $this->logger->error(
                message: 'Failed update todo',
                context: [
                    'id' => $params->id,
                    'action' => Actions::Delete,
                    'exception' => $e,
                ],
            );

            throw new FailedDeleteTodoException(
                message: 'Failed delete todo',
                previous: $e,
            );
        }

        $this->logger->info(
            message: 'Todo delete success',
            context: ['id' => $todo->id, 'action' => Actions::Delete],
        );
    }
}
