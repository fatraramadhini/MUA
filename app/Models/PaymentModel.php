<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentModel extends Model
{

    protected $table = "payment";
    protected $primaryKey = 'id';
    protected $fillable = ["id", "order_kode_pesanan", "file", 'status', "created_at", "updated_at"];
}
