<?php
namespace App\Core\Application\UseCases\Auth;

use App\Core\Domain\Repositories\AuthRepositoryInterface;
use App\Core\Domain\Entities\UserEntity;
use App\Core\Domail\DTO\DataResult;
use App\Core\Domain\Contract\RegisterContract;

class AuthUsecase{
    protected AuthRepositoryInterface $authRepository;
    protected RegisterContract $registerContract;
    
    public function __construct(
        AuthRepositoryInterface $authRepository,
        RegisterContract $registerContract
    )
    {
        $this->authRepository = $authRepository;
        $this->registerContract = $registerContract;

    }

    public function register(UserEntity $user): UserEntity
    {
        return $this -> authRepository -> register($user);
    }
}