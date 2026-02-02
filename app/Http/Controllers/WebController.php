<?php

namespace App\Http\Controllers;

use App\Models\OrderModel;
use App\Models\ProdukModel;
use GuzzleHttp\Handler\Proxy;
use Illuminate\Http\Request;

class WebController extends Controller
{
    public function jadwaL_tersedia()
    {
        // $order = OrderModel::all(['tanggal_pelaksanaan']);
        $order = OrderModel::with(['produk', 'user'])->get();
        return view('website.tanggal-tersedia', compact('order'));
    }

    public function about()
    {
        $produk = ProdukModel::where(['kategori' => "Pernikahan"])->orWhere(['kategori' => "MUA"])->limit(3)->get();
        // return response()->json($produk);
        return view('website.about', compact('produk'));
    }

    public function check_tanggal(Request $request)
    {
        $tanggal = $request->input('tanggal');
        $produkId = $request->input('produk_id');

        $data = OrderModel::with(['produk'])->where("produk_id", $produkId)->whereDate("tanggal_pelaksanaan", $tanggal)->get();
        if ($data->count() > 0) {
            return response()->json(['data' => $data, 'status', 200], 200);
        } else {
            return response()->json(['data' => $data, 'status' => '404'], 404);
        }
    }

    public function layanan($kategori)
    {

        if ($kategori == 'make-up') {
            $dataProduk = ProdukModel::where('kategori', 'MUA')->get();
        } else if ($kategori == "paket-pernikahan") {
            $dataProduk = ProdukModel::where('kategori', 'Pernikahan')->get();
        } else if ($kategori == "baju-karnaval") {
            $dataProduk = ProdukModel::where('kategori', 'Baju')->get();
        } else if ($kategori == "kotak-hantaran") {
            $dataProduk = ProdukModel::where('kategori', 'Hantaran')->get();
        } else if ($kategori == "aqiqah") {
            $dataProduk = ProdukModel::where('kategori', 'Aqiqah')->get();
        } else if ($kategori == "khitan") {
            $dataProduk = ProdukModel::where('kategori', 'Khitan')->get();
        }

        // $dataProduk = ProdukModel::orderBy("kategori", 'asc')->get();

        return view("website.kategori", compact("dataProduk"));
    }
}
