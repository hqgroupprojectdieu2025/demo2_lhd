<?php

namespace App\Core\Domain\Repositories\Auth;

use App\Core\Domain\Entities\Auth\UserEntity;

interface AuthRepositoryInterface
{
    public function register(UserEntity $user): UserEntity;
}
