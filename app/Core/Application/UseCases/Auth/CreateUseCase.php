<?php

namespace App\Core\Application\UseCases\Auth;

use App\Core\Domain\DTO\DataResult;
use App\Core\Domain\Entities\Auth\UserEntity;
use App\Core\Domain\Repositories\Auth\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class CreateUseCase
{
    private UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function execute(array $data): DataResult
    {
        $userEntity = new UserEntity(
            $data['name'],
            $data['email'],
            Hash::make($data['password'])
        );

        $createdUser = $this->userRepository->create($userEntity);

        return new DataResult(true, $createdUser, 'User created successfully.');
    }
}
