<?php

namespace App\Repositories;

use App\Models\UsersModel;
use Illuminate\Support\Facades\Auth;

class AuthRepository
{
    public function getUserLogin($credentials)
    {
        $resultLogin = Auth::attempt($credentials);
        if ($resultLogin) {
            return Auth::user();
        };
        return null;
    }

    public function storeDataRegistrasi($dataRegistrasi)
    {
        return UsersModel::create($dataRegistrasi);
    }
}
