<?php

declare(strict_types=1);

namespace Modules\Users\Services;

use Modules\Users\Models\User;

class RegisterUserService
{
    public function register(array $data): User
    {
        return User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'], // بيتشفّر تلقائيًا بفضل الـ cast
        ]);
    }
}
