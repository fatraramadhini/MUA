<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class UsersModel extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = "users";
    protected $fillable = ["id", "role_id", "username", "email", "password", 'status'];
    public function user_data(): HasOne
    {
        return $this->hasOne(UserDataModel::class, "users_id", "id");
    }
}
