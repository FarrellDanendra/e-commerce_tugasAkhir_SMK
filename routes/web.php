<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CashController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Halaman lupa password
Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');

// Proses pengiriman email reset password
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

// Halaman reset password dengan token
Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');

// Proses reset password
Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.update');

Route::get('/', function () {
    $products = Product::all();
    return view('admin.index', compact('products'));
});

Route::get('/home', [HomeController::class, 'index'])->name('home');

// data user
Route::get('/users', [UserController::class, 'index'])->name('users.index');
// end data user

// cart & checkout
Route::middleware('auth')->group(function () {
    Route::get('cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('cart', [CartController::class, 'store'])->name('cart.store');
    Route::delete('cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
});
// Route untuk pengguna
Route::middleware(['auth'])->group(function () {
    Route::get('/checkout', [OrderController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/store', [OrderController::class, 'store'])->name('checkout.store');
    Route::get('/order/pembayaran/{order}', [OrderController::class, 'pembayaran'])->name('order.pembayaran');
    Route::post('/order/upload-bukti/{order}', [OrderController::class, 'uploadBukti'])->name('order.uploadBukti');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('order.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('order.show');
    Route::post('/orders', [OrderController::class, 'store'])->name('order.store');
    // Route::post('/orders/pembayaran', [OrderController::class, 'pembayaran'])->name('order.pembayaran');
});
// Route untuk admin
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('admin.order.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('admin.order.show');
});
Route::put('/admin/orders/{order}', [App\Http\Controllers\Admin\OrderController::class, 'update'])
    ->name('admin.order.update');
Route::put('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
// end cart & checkout

// Order

Route::get('/orders', [OrderController::class, 'userOrders'])->name('user.orders')->middleware('auth');
Route::get('/orders/{orderId}', [OrderController::class, 'show'])->name('user.orders.show'); 
Route::get('/user/orders/{id}/invoice', [OrderController::class, 'invoice'])->name('user.orders.invoice_user');


// Tambahkan route show untuk melihat detail pesanan
Route::get('admin/orders/{order}/invoice', [App\Http\Controllers\Admin\OrderController::class, 'invoice'])->name('admin.order.invoice');
Route::get('admin/order/{orderId}', [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('admin.order.show');
// End Order
// register
Route::get('/users', [UserController::class, 'index']);
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);
Route::get('/login', [RegisterController::class, 'showLoginForm'])->name('login');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
});
// kategori
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('kategori', KategoriController::class);
});
// halaman untuk user
Route::get('/category', [KategoriController::class, 'userIndex'])->name('user.category.index');
// Halaman untuk Admin
// Route::get('admin/kategori', [KategoriController::class, 'adminIndex'])->name('admin.kategori.index');
// end kategori

// product
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('products', ProductController::class);
});
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
// halaman user product show
Route::get('/products/{id}', [ProductController::class, 'show'])->name('user.products.show');
Route::post('/products/{id}/comments', [ProductController::class, 'storeComment'])->middleware('auth')->name('user.products.comments.store');
// end halaman user product show
// end product


// cash
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('cash', CashController::class);
});
// end cash

// customer
Route::get('/customer', [CustomerController::class, 'index'])->name('admin.customer.index');
Route::delete('/admin/customer/{id}', [CustomerController::class, 'destroy'])->name('admin.customer.destroy');
// end customer


// payment
// Route::prefix('user')->group(function () {
//     Route::get('/payment/{order_id}', [PaymentController::class, 'index'])->name('payment.index');
//     Route::post('/payment/process', [PaymentController::class, 'process'])->name('payment.process');
//     Route::post('/payment/store', [PaymentController::class, 'store'])->name('payment.store');
//     Route::get('/payment/create/{orderId}', [PaymentController::class, 'create'])->name('payment.create');
// });
// Route::prefix('payment')->name('payment.')->middleware('auth')->group(function () {
//     Route::get('{order}', [PaymentController::class, 'index'])->name('index');
//     Route::post('{order}', [PaymentController::class, 'store'])->name('store');
// });

// end payment


// end admin dashboard

Route::resource('dashboard', DashboardController::class);



// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });
Route::middleware('auth')->group(function () {
    // Halaman edit profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    // Proses update profil
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin/index', [AdminController::class, 'index'])->name('admin.index');
});

require __DIR__ . '/auth.php';
