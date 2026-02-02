<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdukModel extends Model
{
    protected $table = "produk";
    protected $keyType = 'string';
    protected $primaryKey = 'id';
    protected $fillable = ["id", "nama", "kategori", "harga", "satuan", "stok", "deskripsi", "foto"];
}
