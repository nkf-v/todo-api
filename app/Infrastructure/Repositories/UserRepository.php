<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Repositories\Exceptions\FailedSaveUserException;
use App\Domain\Repositories\UserRepositoryInterface;
use App\Models\User;
use Throwable;

class UserRepository implements UserRepositoryInterface
{
    /**
     * @throws FailedSaveUserException
     */
    public function save(User $user): void
    {
        try {
            $user->saveOrFail();
        } catch (Throwable $e) {
            throw new FailedSaveUserException(
                message: 'Failed save user',
                previus: $e,
            );
        }
    }
}
