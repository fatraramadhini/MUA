<?php

namespace App\Services;

use App\Repositories\AuthRepository;

class AuthService
{
    private AuthRepository $authRepository;
    public function __construct(AuthRepository $authRepository)
    {
        $this->authRepository = $authRepository;
    }
    public function registrasi($dataRegistrasi)
    {
        return  $this->authRepository->storeDataRegistrasi($dataRegistrasi);
    }

    public function login($credentials)
    {

        $user = $this->authRepository->getUserLogin($credentials);
        if ($user) {
            session(["id" => $user->id, 'role' => $user->role_id, "email" => $user->email, 'username' => $user->username]);
            return $user;
        }
        return null;
    }
}
