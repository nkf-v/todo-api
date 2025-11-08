<?php

namespace App\Domain\Repositories;

use App\Domain\Repositories\Exceptions\FailedDeleteTodoException;
use App\Domain\Repositories\Exceptions\FailedSaveTodoException;
use App\Models\Todo;
use Illuminate\Support\Collection;

interface TodoRepositoryInterface
{
    public function getByUserId(int $userId): Collection;

    /**
     * @throws FailedSaveTodoException
     */
    public function save(Todo $todo): void;

    public function getById(int $id): ?Todo;

    /**
     * @throws FailedDeleteTodoException
     */
    public function delete(Todo $todo): void;
}
