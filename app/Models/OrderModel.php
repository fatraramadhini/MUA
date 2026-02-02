<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrderModel extends Model
{
    protected $table = "order";
    protected $keyType = 'string';
    protected $primaryKey = 'id';
    protected $fillable = ["id", "users_id", "produk_id", "kode_pesanan", "latitude", "longitude", "nomor_telpon", "tanggal_pelaksanaan", "lokasi_pelaksanaan", "status", "message", 'created_at', 'updated_at'];

    public function produk(): HasOne
    {
        return $this->hasOne(ProdukModel::class, "id", "produk_id");
    }

    public function payment(): HasOne
    {
        return $this->hasOne(PaymentModel::class, "order_kode_pesanan", "kode_pesanan");
    }

    public function user(): HasOne
    {
        return $this->hasOne(UsersModel::class, "id", "users_id");
    }
}
