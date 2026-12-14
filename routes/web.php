<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourierController;
use App\Http\Controllers\DaftarMakananController;
use App\Http\Controllers\FoodListController;
use App\Http\Controllers\MilestoneController;
use App\Http\Controllers\OrderNowController;
use App\Http\Controllers\PenukaranPoinController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RestoranController;
use App\Http\Controllers\PengirimanController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\UlasanController;

/*
|--------------------------------------------------------------------------
| Public / Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('login.option');
})->name('option');

Route::get('/signup-as', function () {
    return view('login.role', ['mode' => 'signup']);
})->name('signup.role');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/login/select-role', [AuthController::class, 'showSelectLoginRole'])->name('login.select-role');
Route::post('/login/select-role', [AuthController::class, 'completeSelectLoginRole'])->name('login.select-role.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('signup')->group(function () {
    Route::get('/customer', [AuthController::class, 'showSignupCustomer'])->name('signup.customer');
    Route::post('/customer', [AuthController::class, 'registerCustomer'])->name('signup.customer.post');

    Route::get('/fnb-owner', [AuthController::class, 'showSignupFnbOwner'])->name('signup.fnb-owner');
    Route::post('/fnb-owner', [AuthController::class, 'registerFnbOwner'])->name('signup.fnb-owner.post');

    Route::get('/courrier', [AuthController::class, 'showSignupCourrier'])->name('signup.courrier');
    Route::post('/courrier', [AuthController::class, 'registerCourrier'])->name('signup.courrier.post');
});

/*
|--------------------------------------------------------------------------
| Customer Routes (Role: customer)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:customer'])->group(function () {
    // UC 01
    Route::get('/customer-home', [RestoranController::class, 'index']);
    Route::get('/restaurant-list', [RestoranController::class, 'restaurantList'])->name('restaurant.list');
    Route::get('/search-food', [RestoranController::class, 'searchFood'])->name('food.search');

    // UC 02
    Route::get('/order-now', [OrderNowController::class, 'index']);
    Route::post('/order-now/item/{id}/tambah', [OrderNowController::class, 'tambah']);
    Route::post('/order-now/item/{id}/kurang', [OrderNowController::class, 'kurang']);
    Route::post('/order-now/alamat', [OrderNowController::class, 'updateAddress'])->name('order.update-address');
    Route::match(['get', 'post'], '/your-order', [OrderNowController::class, 'yourOrder'])->name('order.your-order');
    Route::post('/confirm-order', [OrderNowController::class, 'confirmOrder'])->name('order.confirm');

    // UC 01 & UC 02: Food List
    Route::get('/food-list/{restoran}', [FoodListController::class, 'index']);
    Route::post('/food-list/{restoran}/makanan/{makanan}/tambah', [FoodListController::class, 'tambah']);
    Route::post('/food-list/{restoran}/makanan/{makanan}/hapus', [FoodListController::class, 'hapus']);
    Route::match(['get', 'post'], '/beli', [FoodListController::class, 'beli']);

    // UC05 - Memantau Status Pengiriman
    Route::get('/pengiriman/{id}', [PengirimanController::class, 'show']) ->name('customer.pengiriman');
    Route::post('/pengiriman/{id}/cancel', [PengirimanController::class, 'cancel'])->name('customer.pengiriman.cancel');
    // Penilaian restoran (setelah pesanan selesai)
    Route::post('/pengiriman/{id}/ulasan', [UlasanController::class, 'store'])->name('customer.ulasan.store');


// UC08 - Notifikasi pesanan sampai
    Route::get('/activity', [NotifikasiController::class, 'index']) ->name('customer.activity');
    Route::post('/notifikasi/{id}/read', [NotifikasiController::class, 'read']) ->name('customer.notifikasi.read');

});

/*
|--------------------------------------------------------------------------
| Milestone Routes (Role: customer & courier)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:customer,courrier,courier'])->group(function () {
    // UC 06 - Statistik kontribusi (halaman Milestone)
    Route::get('/milestone', [MilestoneController::class, 'index'])->name('milestone');

    // UC 07 - Unduh sertifikat kontribusi
    Route::post('/milestone/download', [MilestoneController::class, 'downloadCertificate'])->name('milestone.download');
});

/*
|--------------------------------------------------------------------------
| Profile Routes (Semua Role: customer, fnb-owner, courrier/courier)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile/name', [ProfileController::class, 'updateName'])->name('profile.update-name');
    Route::put('/profile/address', [ProfileController::class, 'updateAddress'])->name('profile.update-address');
});

/*
|--------------------------------------------------------------------------
| FnB Owner Routes (Role: fnb-owner)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:fnb-owner'])->group(function () {
    Route::get('/your-menu', [DaftarMakananController::class, 'index']);
    Route::get('/set-quantity/{id}', [DaftarMakananController::class, 'setQuantity']);
    Route::post('/set-quantity/{id}', [DaftarMakananController::class, 'confirmQuantity']);

    Route::prefix('fnb-owner')->group(function () {
        Route::get('/', [DaftarMakananController::class, 'index']);
        Route::post('/store', [DaftarMakananController::class, 'store']);
        Route::get('/create', [DaftarMakananController::class, 'create']);
        Route::get('/{id}/edit', [DaftarMakananController::class, 'edit'])->name('makanan.edit');
        Route::put('/{id}', [DaftarMakananController::class, 'update'])->name('makanan.update');
        Route::get('/{id}/set-quantity', [DaftarMakananController::class, 'setQuantity'])->name('makanan.set-quantity');
        Route::post('/{id}/confirm-quantity', [DaftarMakananController::class, 'confirmQuantity'])->name('makanan.confirm-quantity');
        Route::post('/{id}/toggle-status', [DaftarMakananController::class, 'toggleStatus'])->name('makanan.toggle-status');
        Route::delete('/{id}', [DaftarMakananController::class, 'destroy'])->name('makanan.destroy');

        Route::get('/order', [PesananController::class, 'order'])->name('fnb-owner.order');
        Route::get('/history', [PesananController::class, 'history'])->name('fnb-owner.history');
        Route::post('/order/pesanan/{id}/pickup', [PesananController::class, 'updateStatusDriver'])->name('fnb-owner.order.pickup');
    });
});

/*
|--------------------------------------------------------------------------
| Courier Routes (Role: courrier / courier)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:courrier,courier'])->prefix('courier')->group(function () {
    Route::get('/', [CourierController::class, 'foodHero'])->name('courier.home');

    Route::get('/food-hero', [CourierController::class, 'foodHero'])->name('courier.foodhero');
    Route::post('/order/{id}/pick', [CourierController::class, 'pickOrder'])->name('courier.order.pick');

    Route::get('/activity', [CourierController::class, 'activity'])->name('courier.activity');
    Route::get('/activity/history', [CourierController::class, 'history'])->name('courier.history');
    Route::get('/history', [CourierController::class, 'history']);
    Route::post('/order/{id}/deliver', [CourierController::class, 'deliverOrder'])->name('courier.order.deliver');

    // UC 14 - Redeem Points
    Route::get('/redeem-points', [PenukaranPoinController::class, 'index'])->name('courier.redeem');
    Route::get('/redeem-points/{id}/confirm', [PenukaranPoinController::class, 'confirm'])->name('courier.redeem.confirm');
    Route::post('/redeem-points/{id}/redeem', [PenukaranPoinController::class, 'redeem'])->name('courier.redeem.store');
});
