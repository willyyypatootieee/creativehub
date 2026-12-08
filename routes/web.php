<?php

use App\Http\Controllers\Admin\AuthenticatedSessionController as AdminSessionController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BuyerDashboardController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Freelancer\DashboardController as FreelancerDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;



// ==============================
// CHECKOUT
// ==============================

Route::get('/checkout/{id}', function (int $id, CatalogService $catalog) {

    $product = $catalog->findProduct($id);

    abort_unless($product, 404);

    return view('checkout.index', [
        'product' => $product,
        'id' => $id,
    ]);

})->name('checkout.show');



Route::post('/checkout/{id}', function (
    CatalogService $catalog,
    int $id
) {
    $product = $catalog->findProduct($id);

    abort_unless($product, 404);

    $validated = request()->validate([
        'nama' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'catatan' => 'nullable|string|max:1000',
    ]);

    DB::table('orders')->insert([
        'product_id' => $id,
        'product_name' => $product['name'],
        'seller_name' => $product['seller'],
        'buyer_name' => $validated['nama'],
        'buyer_email' => $validated['email'],
        'price' => $product['price'],
        'catatan' => $validated['catatan'] ?? null,
        'status' => 'Menunggu',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect()
        ->route('checkout.show', $id)
        ->with('success', 'Pesanan berhasil disimpan!');

})->name('checkout.store');




Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/landing', fn () => view('landing.index'))->name('landing');

Route::resource('products', ProductController::class)->only(['index', 'show']);
Route::get('/people', [UserController::class, 'index'])->name('users.index');
Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
    Route::get('/admin/login', [AdminSessionController::class, 'create'])->name('admin.login');
    Route::post('/admin/login', [AdminSessionController::class, 'store'])->middleware('throttle:6,1')->name('admin.login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');
Route::post('/midtrans/notifications', MidtransWebhookController::class)->name('midtrans.notifications');

Route::middleware(['auth', 'role:buyer'])->prefix('buyer')->name('buyer.')->group(function (): void {
    Route::get('/dashboard', [BuyerDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/messages', [BuyerDashboardController::class, 'messages'])->name('messages');
    Route::get('/reviews', [BuyerDashboardController::class, 'reviews'])->name('reviews');
    Route::get('/settings', [BuyerDashboardController::class, 'settings'])->name('settings');
    Route::get('/listings', [BuyerDashboardController::class, 'listings'])->name('listings');
});

Route::middleware(['auth', 'role:buyer'])->group(function (): void {
    Route::post('/checkout/{product}', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/{order}/finish', [CheckoutController::class, 'finish'])->name('checkout.finish');
    Route::get('/checkout/{order}/unfinish', [CheckoutController::class, 'unfinish'])->name('checkout.unfinish');
    Route::get('/checkout/{order}/error', [CheckoutController::class, 'error'])->name('checkout.error');
});

Route::middleware(['auth', 'role:freelancer'])->prefix('freelancer')->name('freelancer.')->group(function (): void {
    Route::get('/dashboard', [FreelancerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/messages', [FreelancerDashboardController::class, 'messages'])->name('messages');
    Route::get('/listings', [FreelancerDashboardController::class, 'listings'])->name('listings');
    Route::get('/reviews', [FreelancerDashboardController::class, 'reviews'])->name('reviews');
    Route::get('/settings', [FreelancerDashboardController::class, 'settings'])->name('settings');
});

Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.dashboard');
