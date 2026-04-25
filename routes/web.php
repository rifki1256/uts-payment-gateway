<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelajariLebihLanjutController;
use App\Http\Controllers\AfterLoginController;
use App\Http\Controllers\AfterLogin1Controller;
use App\Http\Controllers\MelonController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Checkout1Controller;
use App\Http\Controllers\Checkout2Controller;
use App\Http\Controllers\RiwayatPesananController;
use App\Http\Controllers\RiwayatPesananController1;
use App\Http\Controllers\RincianPesananController;
use App\Http\Controllers\TentangAfterLoginController;
use App\Http\Controllers\TentangAfterLogin1Controller;
use App\Http\Controllers\HubungiKamiController;
use App\Http\Controllers\Api\CheckoutController;

Route::get('/bayar', [CheckoutController::class, 'bayar']);


Route::get('/hubungi-kami', [HubungiKamiController::class, 'index']) ->name('hubungi.kami');

/* HALAMAN UTAMA */
Route::get('/', [HomeController::class, 'index']) ->name('home');

/* PRODUK */
Route::resource('produk', ProdukController::class);

/* PROFILE */
Route::get('/profile', [ProfileController::class, 'index']) ->name('profile');

/* TENTANG KAMI */
Route::get('/tentang-kami', [AboutController::class, 'index']) ->name('tentang');

#Login
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginProcess'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

#Register
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

#Edit akun
Route::middleware('auth')->group(function () {
Route::get('/edit-akun', [AuthController::class, 'editAkun'])->name('akun.edit');
Route::post('/edit-akun', [AuthController::class, 'updateAkun'])->name('akun.update');});

#edit profile
Route::get('/edit-profil', [AuthController::class, 'editProfil'])->name('profil.edit');
Route::post('/edit-profil', [AuthController::class, 'updateProfil'])->name('profil.update');

#edit detail
Route::get('/edit-detail-akun', [AuthController::class, 'editDetailAkun'])->name('detail.edit');
Route::post('/edit-detail-akun', [AuthController::class, 'updateDetailAkun'])->name('detail.update');

#edit alamat pengiriman
Route::get('/edit-alamat', [AuthController::class, 'editAlamat'])->name('alamat.edit');
Route::post('/edit-alamat', [AuthController::class, 'updateAlamat'])->name('alamat.update');

#Pelajari
Route::get('/pelajari-lebih-lanjut', [PelajariLebihLanjutController::class, 'index']) ->name('pelajari');

#AfterLogin
Route::get('/after-login', [AfterLoginController::class, 'index']) ->name('afterlogin');

#AfterLogin1
Route::get('/after-login1', [AfterLogin1Controller::class, 'index']) ->name('afterlogin1');

#Klik melon setelah login
Route::get('/melon-premium', [MelonController::class, 'premium']) ->name('melon.premium');

#Cart
Route::get('/keranjang', [CartController::class, 'index'])->name('keranjang')->middleware('auth');

Route::post('/cart/add/{id_produk}', [CartController::class, 'addToCart'])->name('cart.add')->middleware('auth');

#Shoping1
Route::get('/checkout1', [Checkout1Controller::class, 'index'])->name('checkout1')->middleware('auth');
Route::get('/checkout/success', [Checkout1Controller::class, 'success'])->name('checkout.success');

#Shopiing2
Route::get('/checkout2', [Checkout2Controller::class, 'index']) ->name('checkout2');
Route::get('/checkout/success2', [Checkout2Controller::class, 'success'])->name('checkout.success2');

#Riwayat Pesanan
Route::get('/riwayat-pesanan', [RiwayatPesananController::class, 'index']) ->name('riwayat.pesanan');

#Riwayat Pesanan
Route::get('/riwayat-pesanan1', [RiwayatPesananController1::class, 'index']) ->name('riwayat.pesanan1');

#Rincian Pesanan
Route::get('/rincian-pesanan', [RincianPesananController::class, 'index']) ->name('rincian.pesanan');

#tentangafterlogin
Route::get('/after-login/tentang-kami', [TentangAfterLoginController::class, 'index']) ->name('afterlogin.tentang');

#tentangafterlogin
Route::get('/after-login/tentang-kami1', [TentangAfterLogin1Controller::class, 'index']) ->name('afterlogin.tentang1');
Route::post('/cart/add/{id_produk}', [CartController::class, 'addToCart'])->name('cart.add')->middleware('auth');