<?php

namespace App\Infrastructure\Repositories\Auth;

use App\Core\Domain\Entities\Auth\UserEntity;
use App\Core\Domain\Repositories\Auth\UserRepositoryInterface;
use App\Infrastructure\Persistence\Models\User;
use App\Core\Domain\DTO\Result\DataResult;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use DB;
use Log;

class UserRepository implements UserRepositoryInterface
{
    public function create(UserEntity $user): UserEntity
    {
        $created = User::create([
            'name' => $user->name,
            'email' => $user->email,
            'password' => $user->password,
        ]);

        return new UserEntity($created->name, $created->email);
    }
}
