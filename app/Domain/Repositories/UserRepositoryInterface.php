<?php

namespace App\Domain\Repositories;

use App\Domain\Repositories\Exceptions\FailedSaveUserException;
use App\Models\User;

interface UserRepositoryInterface
{
    /**
     * @throws FailedSaveUserException
     */
    public function save(User $user): void;
}
