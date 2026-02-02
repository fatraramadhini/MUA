<?php

namespace App\Http\Controllers;

use App\DataTables\OrderDataTable;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\ProdukModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Nette\Utils\Json;

class OrderController extends Controller
{
    public function admin_order(OrderDataTable $dataTable)
    {

        return $dataTable->render("admin-views.order");
        // $dataOrder = OrderModel::with(['produk'])->get();
        // return view('admin-views.order', compact("dataOrder"));
    }


    public function client_order()
    {
        $dataOrder = OrderModel::with(['user', 'payment'])->where(['users_id' => session('id')])->get();
        // return response()->json($dataOrder);
        return view('client-views.order', compact('dataOrder'));
    }

    public function detail_order($kodePesanan)
    {
        $order = OrderModel::with(['payment', 'produk', 'user' => function ($query) {
            return $query->with("user_data");
        }])->where('kode_pesanan', $kodePesanan)->first();
        // return response()->json($order);
        return view("admin-views.detail-order", compact("order"));
    }

    function form_upload_bukti_bayar($kodePesanan)
    {
        $order = OrderModel::with(['payment'])->where(['kode_pesanan' => $kodePesanan])->first();
        // return response()->json($order);
        return view('client-views.form-upload-bukti-bayar', compact("order"));
    }

    function upload_bukti_bayar(Request $request)
    {
        $request->validate(['file_bukti' => ['required', 'mimes:pdf,jpg,jpeg,png']]);
        $resultStoreFile = $request->file('file_bukti')->store('/bukti-bayar');
        $dataUpload = [
            "id" => strtoupper(Str::random(20)),
            "order_kode_pesanan" => $request->post('kode_pesanan'),
            "file" => $resultStoreFile,
            "status" => "Pending"
        ];
        $resultStore = PaymentModel::create($dataUpload);
        if ($resultStore) {
            return redirect('/client/order')->with("message", "Berhasil upload bukti pembayaran!");
        }
        return back()->with("message", "Gagal upload bukti pembayaran!");
    }

    function accept_bukti_bayar($kodePesanan, $produkId)
    {
        $order = OrderModel::where(['kode_pesanan' => $kodePesanan])->update(['status' => "Paid"]);
        $payment = PaymentModel::where(['order_kode_pesanan' => $kodePesanan])->update(['status' => "Accept"]);
        // $produk = ProdukModel::find($produkId);

        // DB::transaction(function () use ($kodePesanan, $produkId) {

        //     // $produk = ProdukModel::where(['id' => $produkId])->update(['status' => "Booking"]);

        // });
        return redirect('/admin/order')->with("message", "Berhasil accept bukti bayar!");
    }

    public function done_produk($produkId, $orderId)
    {
        $produk = ProdukModel::find($produkId);
        if ($produk) {
            // $produk->status = "Ready";
            if ($produk->kategori == "Baju" || $produk->kategori == "Hantaran") {
                $produk->stok += 1;
            }
            $produk->save();
            OrderModel::where(['id' => $orderId])->update(['status' => "Done"]);
            return redirect('/admin/order');
        }

        return back()->with('message', 'produk tidak ditemukan');
    }

    function reject_bukti_bayar($kodePesanan)
    {
        DB::transaction(function () use ($kodePesanan) {
            $order = OrderModel::where(['kode_pesanan' => $kodePesanan])->update(['status' => "Pending"]);
            $payment = PaymentModel::where(['order_kode_pesanan' => $kodePesanan])->update(['status' => "Reject"]);
        });
        return redirect('/admin/order')->with("message", "Berhasil reject bukti bayar!");
    }

    public function store_order(Request $request)
    {
        $dataOrder = $request->validate([
            "tanggal_pelaksanaan" => ['required', 'date'],
            "lokasi_pelaksanaan" => ['required'],
            "produk_id" => ['required'],
            "nomor_telpon" => ['required', 'numeric'],
            "latitude" => ['required'],
            'longitude' => ['required'],
            "message" => ['required']
        ]);

        $produk = ProdukModel::find($dataOrder['produk_id']);
        // return response()->json($produk);

        if ($produk->kategori == "Pernikahan" || $produk->kategori == "Aqiqah" || $produk->kategori == "Khitan") {

            $order = OrderModel::where('produk_id', $produk->id)->whereDate('tanggal_pelaksanaan', Carbon::parse($dataOrder['tanggal_pelaksanaan'])->toDateString())->first();
            // return response()->json($order);

            if ($order) {
                return back()->with("error-message", "Mohon maaf layanan tidak tersedia pada tanggal ini!");
            } else {
                goto store;
            }
            // goto store;
        } else {
            goto check_stoke;
        }

        check_stoke:

        if ($produk->stok <= 0) {
            return back()->with('error-message', "Maaf saat ini stok layanan ini tidak tersedia");
        }

        store:

        // return response()->json($request->post());
        $dataOrder['id'] = strtoupper(Str::random(20));
        $dataOrder['users_id'] = session('id');
        $dataOrder['kode_pesanan'] = rand(10000000000000000, 99999999999999999); //strtoupper(Str::random(20));
        $dataOrder['status'] = "Pending";

        // return response()->json($dataOrder);
        $resultStore = OrderModel::create($dataOrder);
        if ($resultStore) {
            $produk->stok -= 1;
            $produk->save();
            return redirect("/client/order")->with("message", "Order berhasil dibuat, silahkan lakukan pembayaran dan upload bukti pembayaran ke sistem!");
        }
        return redirect("/")->with("error-message", "Gagal simpan order anda!");
    }
}
