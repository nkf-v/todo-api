<?php

namespace App\Application\UseCases\User\Dto;

readonly class UserRegisterParams
{
    public function __construct(
        public string $email,
        public string $password,
    ) {
    }
}
