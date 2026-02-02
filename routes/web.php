<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\WebController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\ClientMiddleware;
use App\Http\Middleware\UserMiddleware;
use App\Models\ProdukModel;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/admin/dashboard', function () {
//     return view('admin-views.dashboard');
// });



Route::get('/', [ProdukController::class, "landing_index"]);

Route::get('/layanan/{kategori}', [WebController::class, 'layanan']);

// Route::get("/", function () {
//     return view('website.home');
// });

Route::get('/detail/{id}', [ProdukController::class, "detail"]);
Route::get('/order-product/{produkId}', [ProdukController::class, "order_product"])->middleware(ClientMiddleware::class);
Route::post('/store-order', [OrderController::class, "store_order"])->name("store.order")->middleware(ClientMiddleware::class);

Route::middleware(AdminMiddleware::class)->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, "index"]);
    Route::get('/admin/produk', [ProdukController::class, "index"]);
    Route::get('/admin/produk/edit/{produkId}', [ProdukController::class, "form_edit_produk"]);
    Route::post('/admin/produk/edit', [ProdukController::class, "edit_produk"])->name("produk.edit");
    Route::get('/admin/form-tambah-produk', [ProdukController::class, "form_tambah_produk"]);
    Route::post('/admin/tambah_produk', [ProdukController::class, "store_produk"])->name("produk.tambah");
    Route::get('/admin/detail-order/{id}', [OrderController::class, "detail_order"]);
    Route::get('/admin/order', [OrderController::class, "admin_order"]);
    Route::get('/admin/accept-bukti-bayar/{kodePesanan}/{produkId}', [OrderController::class, "accept_bukti_bayar"]);
    Route::get('/admin/reject-bukti-bayar/{kodePesanan}', [OrderController::class, "reject_bukti_bayar"]);
    Route::get('/admin/done-produk/{produkId}/{orderId}', [OrderController::class, "done_produk"]);
});


Route::get("/verifikasi-email/{userId}", [AuthController::class, "verifikasi_email"]);

Route::middleware(UserMiddleware::class)->group(function () {
    Route::get('/client/dashboard', [ClientController::class, "dashboard"]);
    Route::get('/client/order', [OrderController::class, 'client_order']);
    Route::get('/client/form-upload-bukti-bayar/{kodePesanan}', [OrderController::class, "form_upload_bukti_bayar"]);
    Route::post('/client/upload-bukti-bayar', [OrderController::class, "upload_bukti_bayar"]);
});

Route::get('/jadwal-tersedia', [WebController::class, "jadwal_tersedia"]);
Route::get('/about', [WebController::class, "about"]);
Route::get('/check-tanggal-produk', [WebController::class, "check_tanggal"]);

Route::get('/login', [AuthController::class, "login"]);

Route::get('/logout', [AuthController::class, "logout"]);

Route::get('/register', [AuthController::class, "registrasi"]);

Route::post('/auth', [AuthController::class, "auth"])->name("auth.login");
Route::post('/store-data-diri', [AuthController::class, 'store_data_diri'])->name('auth.storeDataDiri');

Route::post("/registrasi", [AuthController::class, "register"])->name("auth.registrasi");
