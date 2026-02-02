<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProdukRequest;
use App\Models\OrderModel;
use App\Models\ProdukModel;
use App\Services\ProdukService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProdukController extends Controller
{
    private ProdukService $produkService;

    public function __construct(ProdukService $produkService)
    {
        $this->produkService = $produkService;
    }

    public function form_edit_produk($produkId)
    {
        $produk = ProdukModel::find($produkId);
        if ($produk) {
            return view('admin-views.edit-produk', compact('produk'));
        }
        return back()->with("error-message", "Data tidak ditemukan!");
    }

    public function edit_produk(Request $request)
    {

        $request->validate([
            "nama" => ['required'],
            "harga" => ['required'],
            "satuan" => ['required'],
            "stok" => ['numeric'],
            "kategori" => ['required', "not_in:Pilih"],
            "deskripsi" => ['required'],
        ]);

        $produk = ProdukModel::find($request->post('id'));

        if ($produk) {
            $produk->nama = $request->post('nama');
            $produk->harga = $request->post('harga');
            $produk->satuan = $request->post('satuan');
            $produk->stok = $request->post('stok');
            $produk->kategori = $request->post('kategori');
            $produk->deskripsi = $request->post('deskripsi');
            if ($request->hasFile('foto')) {
                $produk->foto = $request->file('foto')->store("/uploads");
            }
            $produk->save();
            return redirect('/admin/produk')->with('message', "Berhasil edit data!");
        }

        return back()->with('error-message', "Gagal edit data!");
    }

    function landing_index()
    {
        $dataProduk = DB::select('SELECT produk.*, (SELECT COUNT(*) FROM `order` WHERE `order`.produk_id = produk.id) as jumlah_order FROM `produk`'); //ProdukModel::orderBy("kategori", 'asc')->get();
        // return response()->json($dataProduk);
        return view("website.index", compact("dataProduk"));
    }

    function order_product($id)
    {
        $product = ProdukModel::find($id);
        return view("website.form-order", compact("product"));
    }

    function detail($id)
    {
        $produk = ProdukModel::find($id);
        return view("website.detail", compact("produk"));
    }

    public function index()
    {
        $dataProduk = $this->produkService->allProduk();
        return view("admin-views.produk", compact("dataProduk"));
    }

    public function form_tambah_produk()
    {
        return view('admin-views.tambah-produk');
    }

    public function store_produk(ProdukRequest $request)
    {
        $dataProduk = $request->validated();
        $resultStoreFile = $request->file('foto')->store("uploads", "public");
        if ($resultStoreFile) {
            $dataProduk['id'] = strtoupper(Str::random(20));
            $dataProduk['foto'] = $resultStoreFile;
            $dataProduk['status'] = "Ready";
            $resultInsertProduk = $this->produkService->tambahProduk($dataProduk);
            if ($resultInsertProduk != null) {
                return redirect($resultInsertProduk['path'])->with("message", $resultInsertProduk['message']);
            }
        }
        return back()->with("message", "Gagal tambah data produk!");
    }
}
