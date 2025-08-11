<?php

namespace App\Core\Domain\Repositories\Auth;

use App\Core\Domain\Entities\Auth\UserEntity;

interface UserRepositoryInterface
{
    public function create(UserEntity $user): UserEntity;
    public function findByEmail(string $email): UserEntity;
    public function findById(string $id): UserEntity;
    public function update(UserEntity $user): UserEntity;
    public function delete(UserEntity $user): void;
    public function getAll(): array;
    public function getById(string $id): UserEntity;
    public function getByEmail(string $email): UserEntity;
}
