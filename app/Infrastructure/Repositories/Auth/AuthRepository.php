<?php

namespace App\Infrastructure\Repositories\Auth;

use App\Core\Domain\Entities\Auth\UserEntity;
use App\Core\Domain\Repositories\Auth\AuthRepositoryInterface;
use App\Infrastructure\Persistence\Models\User;
use App\Core\Domain\DTO\Result\DataResult;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use DB;
use Log;

class AuthRepository implements AuthRepositoryInterface
{
    public function register(UserEntity $user): UserEntity
    {
        $result = User::create([
            'name' => $user->name,
            'email' => $user->email,
            'password' => Hash::make($user->password),
        ]);

        return new UserEntity($created->name, $created->email);
    }
}
