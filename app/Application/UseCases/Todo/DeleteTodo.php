<?php

namespace App\Application\UseCases\Todo;

use App\Application\UseCases\Todo\Dto\DeleteTodoParams;
use App\Application\UseCases\Todo\Dto\GetTodoParams;
use App\Application\UseCases\Todo\Exceptions\FailedDeleteTodoException;
use App\Application\UseCases\Todo\Exceptions\NotFoundTodoException;
use App\Domain\Repositories\Exceptions\FailedDeleteTodoException as DomainFailedDeleteTodoException;
use App\Domain\Repositories\TodoRepositoryInterface;

class DeleteTodo
{
    public function __construct(
        private readonly TodoRepositoryInterface $repository,
        private readonly GetTodo $getTodo,
    )
    {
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
            throw new FailedDeleteTodoException(previous: $e);
        }
    }
}
