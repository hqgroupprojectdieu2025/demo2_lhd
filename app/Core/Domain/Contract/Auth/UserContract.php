<?php

namespace App\Core\Domain\Contract\Auth;

use App\Core\Domain\Entities\Auth\UserEntity;

interface UserContract
{
    public function createUser(UserEntity $user): UserEntity;
}
