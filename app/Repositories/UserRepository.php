<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    /**
     * Buscar un usuario por su correo electrónico
     */
    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }
}