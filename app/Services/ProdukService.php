<?php

namespace App\Services;

use App\Repositories\ProdukRepository;

class ProdukService
{
    private ProdukRepository $produkRepository;

    public function __construct(ProdukRepository $produkRepository)
    {
        $this->produkRepository = $produkRepository;
    }

    public function allProduk()
    {
        return $this->produkRepository->getAllProduk();
    }

    public function tambahProduk($dataProduk)
    {
        $resultInsertProduk = $this->produkRepository->tambahDataProduk($dataProduk);

        if ($resultInsertProduk) {
            return ['status' => 201, "message" => "Data produk berhasil ditambah!", "path" => "/admin/produk"];
        }
        return null;
    }
}
