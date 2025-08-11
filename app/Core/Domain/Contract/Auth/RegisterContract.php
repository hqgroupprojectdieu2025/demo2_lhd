<?php

namespace App\Core\Domain\Contract\Auth;

use App\Infrastructure\Persistence\Models\User;
use App\Core\Domain\DTO\DataResult;
use App\Core\Domain\Entities\UserEntity;
use Illuminate\Support\Facades\Auth;

class RegisterContract
{
    public function execute(?User $user, string $password): DataResult
    {
        if($user -> email){
            return DataResult::error("Email đã tồn tại trong hệ thống. Vui lòng sử dụng email khác.", 400);
        }

        $hashedPassword = Hash::make($password);

        $result = new UserEntity($user -> toArray());
        return DataResult::success($result, 'Đăng ký tài khoản thành công', 200);
    }
}