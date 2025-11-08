<?php

namespace App\Application\UseCases\User\Dto;

use App\Models\User;

readonly class UserRegisterResult
{
    public function __construct(
        private string $token,
        private User   $user,
    ) {
    }

    public function toArray(): array
    {
        return [
            'token' => $this->token,
            'user' => [
                'id' => $this->user->id,
                'email' => $this->user->email,
            ],
        ];
    }
}
