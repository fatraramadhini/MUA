<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserDataModel extends Model
{
    protected $table = "user_data";
    protected $fillable = ["id", "users_id", "nama", "email", 'no_hp', 'alamat', 'created_at', 'updated_at'];
}
