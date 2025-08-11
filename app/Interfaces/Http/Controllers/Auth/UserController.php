<?php

namespace App\Interfaces\Http\Controllers\Auth;

use App\Core\Application\UseCases\Auth\CreateUserUseCase;
use Illuminate\Http\Request;

class UserController
{
    private CreateUserUseCase $createUserUseCase;

    public function __construct(CreateUserUseCase $createUserUseCase)
    {
        $this->createUserUseCase = $createUserUseCase;
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $result = $this->createUserUseCase->execute($data);

        return response()->json($result);
    }
}
