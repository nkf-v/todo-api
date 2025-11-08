<?php

namespace App\Application\UseCases\User;

use App\Application\UseCases\User\Dto\UserRegisterParams;
use App\Application\UseCases\User\Dto\UserRegisterResult;
use App\Application\UseCases\User\Exceptions\FailedRegisterUserException;
use App\Domain\Repositories\Exceptions\FailedSaveUserException;
use App\Domain\Repositories\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserRegister
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ){
    }

    /**
     * @throws FailedRegisterUserException
     */
    public function execute(UserRegisterParams $params): UserRegisterResult
    {
        $user = new User();
        $user->email = $params->email;
        $user->password = Hash::make($params->password);

        try {
            $this->userRepository->save($user);
        } catch (FailedSaveUserException $e) {
            throw new FailedRegisterUserException($e);
        }

        return new UserRegisterResult(
            token: $user->createToken('auth_token')->plainTextToken,
            user: $user,
        );
    }
}
