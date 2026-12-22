<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Api\ExportController;
use App\Http\Controllers\Api\ImportController;
use App\Http\Controllers\Api\SheetsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\CourierController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OwnerController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API
|--------------------------------------------------------------------------
*/
Route::prefix('api')->middleware('sheets.key')->group(function () {
    Route::get('/export/{tabel}',  [ExportController::class, 'show']);
    Route::post('/import/{tabel}', [ImportController::class, 'store']);
    Route::post('/sheets/semua',   [SheetsController::class, 'kirimSemua']);
    Route::post('/sheets/{tabel}', [SheetsController::class, 'kirimTabel']);
});

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk/{id}', [HomeController::class, 'product'])->name('product.show');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::get('/masuk', [AuthController::class, 'loginForm'])->name('login');
Route::post('/masuk', [AuthController::class, 'login'])->name('login.post');
Route::get('/daftar', [AuthController::class, 'registerForm'])->name('register');
Route::post('/daftar', [AuthController::class, 'register'])->name('register.post');
Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Pembeli
|--------------------------------------------------------------------------
*/
Route::middleware(RoleMiddleware::class.':pembeli')->group(function () {
    Route::get('/keranjang', [BuyerController::class, 'cart'])->name('cart');
    Route::post('/keranjang', [BuyerController::class, 'cartAdd'])->name('cart.add');
    Route::post('/keranjang/hapus-terpilih', [BuyerController::class, 'cartRemoveSelected'])->name('cart.remove.selected');
    Route::post('/keranjang/{id}/hapus', [BuyerController::class, 'cartRemove'])->name('cart.remove');
    Route::post('/keranjang/{id}/ubah', [BuyerController::class, 'cartUpdate'])->name('cart.update');
    Route::post('/keranjang/kosongkan', [BuyerController::class, 'cartClear'])->name('cart.clear');

    Route::get('/checkout', [BuyerController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [BuyerController::class, 'placeOrder'])->name('checkout.post');
    Route::post('/alamat', [BuyerController::class, 'addressStore'])->name('address.store');

    Route::get('/pesanan', [BuyerController::class, 'orders'])->name('orders');
    Route::get('/pesanan/{id}', [BuyerController::class, 'orderShow'])->name('orders.show');
    Route::post('/pesanan/{id}/bukti', [BuyerController::class, 'payProof'])->name('orders.proof');

    Route::get('/profil', [BuyerController::class, 'profile'])->name('profile');
    Route::post('/profil', [BuyerController::class, 'profileUpdate'])->name('profile.update');
    Route::post('/profil/password', [BuyerController::class, 'passwordUpdate'])->name('password.update');
    Route::post('/profil/lokasi', [BuyerController::class, 'saveLocation'])->name('profile.location');
});

/*
|--------------------------------------------------------------------------
| Pemilik toko
|--------------------------------------------------------------------------
*/
Route::prefix('pemilik')->middleware(RoleMiddleware::class.':pemilik')->name('owner.')->group(function () {
    Route::get('/', [OwnerController::class, 'dashboard'])->name('dashboard');
    Route::get('/pesanan/{id}', [OwnerController::class, 'order'])->name('order');
    Route::post('/pesanan/{id}/aksi', [OwnerController::class, 'orderAction'])->name('order.action');
    Route::post('/pesanan/{id}/kurir', [OwnerController::class, 'assign'])->name('order.assign');
    Route::post('/pembayaran/{id}/verifikasi', [OwnerController::class, 'verifyPayment'])->name('payment.verify');
    Route::get('/produk', [OwnerController::class, 'products'])->name('products');
    Route::post('/produk', [OwnerController::class, 'productStore'])->name('products.store');
    Route::post('/produk/{id}', [OwnerController::class, 'productUpdate'])->name('products.update');
    Route::post('/produk/{id}/hapus', [OwnerController::class, 'productDelete'])->name('products.delete');
    Route::post('/kategori', [OwnerController::class, 'categoryStore'])->name('categories.store');
    Route::get('/profil', [OwnerController::class, 'profile'])->name('profile');
    Route::post('/profil', [OwnerController::class, 'profileUpdate'])->name('profile.update');
    Route::get('/kurir', [OwnerController::class, 'couriers'])->name('couriers');
    Route::post('/kurir', [OwnerController::class, 'courierStore'])->name('couriers.store');
});

/*
|--------------------------------------------------------------------------
| Kurir
|--------------------------------------------------------------------------
*/
Route::prefix('kurir')->middleware(RoleMiddleware::class.':kurir')->name('courier.')->group(function () {
    Route::get('/', [CourierController::class, 'index'])->name('index');
    Route::post('/{id}/aksi', [CourierController::class, 'action'])->name('action');
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(RoleMiddleware::class.':admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // User
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{id}/toggle', [AdminController::class, 'toggleUser'])->name('users.toggle');
    Route::post('/users/{id}/hapus', [AdminController::class, 'deleteUser'])->name('users.delete');

    // Kategori
    Route::get('/kategori', [AdminController::class, 'categories'])->name('categories');
    Route::post('/kategori', [AdminController::class, 'categoryStore'])->name('categories.store');
    Route::post('/kategori/{id}/hapus', [AdminController::class, 'categoryDelete'])->name('categories.delete');

    // Produk
    Route::get('/produk', [AdminController::class, 'products'])->name('products');
    Route::post('/produk', [AdminController::class, 'productStore'])->name('products.store');
    Route::post('/produk/{id}/ubah', [AdminController::class, 'productUpdate'])->name('products.update');
    Route::post('/produk/{id}/toggle', [AdminController::class, 'toggleProduct'])->name('products.toggle');
    Route::post('/produk/{id}/hapus', [AdminController::class, 'deleteProduct'])->name('products.delete');

    // Pesanan
    Route::get('/pesanan', [AdminController::class, 'orders'])->name('orders');
    Route::post('/pesanan/{id}/hapus', [AdminController::class, 'deleteOrder'])->name('orders.delete');

    // Pengaturan Toko
    Route::get('/toko', [AdminController::class, 'storeSettings'])->name('store');
    Route::post('/toko', [AdminController::class, 'storeSettingsUpdate'])->name('store.update');

    // Pesanan — proses
Route::get('/pesanan/{id}', [AdminController::class, 'orderDetail'])->name('order.detail');
Route::post('/pesanan/{id}/aksi', [AdminController::class, 'orderAction'])->name('order.action');
Route::post('/pesanan/{id}/kurir', [AdminController::class, 'orderAssignCourier'])->name('order.assign');
Route::post('/pembayaran/{id}/verifikasi', [AdminController::class, 'orderVerifyPayment'])->name('payment.verify');

// Kurir
Route::get('/kurir', [AdminController::class, 'couriers'])->name('couriers');
Route::post('/kurir', [AdminController::class, 'courierStore'])->name('couriers.store');
Route::post('/kurir/existing', [AdminController::class, 'courierAddExisting'])->name('couriers.add-existing');
Route::post('/kurir/{id}/toggle', [AdminController::class, 'courierToggle'])->name('couriers.toggle');
Route::post('/kurir/{id}/hapus', [AdminController::class, 'courierDelete'])->name('couriers.delete');
// Kirim ke Google Sheets
    Route::post('/kirim-sheets', [AdminController::class, 'kirimKeSheets'])->name('kirim.sheets');
});

/*
|--------------------------------------------------------------------------
| Cek instalasi
|--------------------------------------------------------------------------
*/
Route::get('/cek', function () {
    abort_unless(config('app.debug'), 404);
    $dir = storage_path('app/pidiemart');
    @mkdir($dir, 0775, true);

    return response()->json([
        'php' => PHP_VERSION,
        'laravel' => app()->version(),
        'folder_data_bisa_ditulis' => is_writable($dir),
        'jumlah_toko' => count(app(\App\Contracts\DataStore::class)->all('stores')),
        'jumlah_produk' => count(app(\App\Contracts\DataStore::class)->all('products')),
        'session' => config('session.driver'),
        'cache' => config('cache.default'),
    ]);
});