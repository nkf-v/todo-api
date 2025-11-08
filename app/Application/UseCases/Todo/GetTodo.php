<?php

namespace App\Application\UseCases\Todo;

use App\Application\UseCases\Todo\Dto\GetTodoParams;
use App\Application\UseCases\Todo\Exceptions\NotFoundTodoException;
use App\Domain\Repositories\TodoRepositoryInterface;
use App\Domain\Todo\Enums\Actions;
use App\Models\Todo;
use Psr\Log\LoggerInterface;

class GetTodo
{
    public function __construct(
        private readonly TodoRepositoryInterface $todoRepository,
        private readonly LoggerInterface $logger,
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
            $this->logger->warning(
                message: 'Not found todo',
                context: [
                    'action' => Actions::Read,
                    'params' => [
                        'id' => $params->id,
                        'user_id' => $params->userId,
                    ],
                ],
            );

            throw new NotFoundTodoException();
        }

        return $todo;
    }
}
