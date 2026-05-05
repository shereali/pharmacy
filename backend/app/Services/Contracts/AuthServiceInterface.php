<?php

namespace App\Services\Contracts;

use App\DTOs\UserDTO;
use Illuminate\Http\Request;

interface AuthServiceInterface
{
    public function register(UserDTO $dto): array;
    public function login(array $credentials): array;
    public function logout(Request $request): void;
    public function getCurrentUser(Request $request): ?array;
    public function refreshToken(Request $request): array;
}
