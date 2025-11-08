<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Repositories\Exceptions\FailedDeleteTodoException;
use App\Domain\Repositories\Exceptions\FailedSaveTodoException;
use App\Domain\Repositories\TodoRepositoryInterface;
use App\Models\Todo;
use Illuminate\Support\Collection;
use Throwable;

class TodoRepository implements TodoRepositoryInterface
{
    public function getByUserId(int $userId): Collection
    {
        return Todo::query()->where('user_id', $userId)->get();
    }

    /**
     * @throws FailedSaveTodoException
     */
    public function save(Todo $todo): void
    {
        try {
            $todo->saveOrFail();
        } catch (Throwable $e) {
            throw new FailedSaveTodoException(
                message: 'Failed create todo',
                previous: $e,
            );
        }
    }

    public function getById(int $id): ?Todo
    {
        return Todo::query()->find($id);
    }

    /**
     * @throws FailedDeleteTodoException
     */
    public function delete(Todo $todo): void
    {
        try {
            $todo->deleteOrFail();
        } catch (Throwable $e) {
            throw new FailedDeleteTodoException(
                message: 'Failed delete todo',
                previous: $e,
            );
        }
    }
}
