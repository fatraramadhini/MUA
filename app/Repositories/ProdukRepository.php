<?php

namespace App\Repositories;

use App\Models\ProdukModel;

class ProdukRepository
{

    public function getAllProduk()
    {
        return ProdukModel::all();
    }
    public function tambahDataProduk($dataProduk)
    {
        return ProdukModel::create($dataProduk);
    }
}
