<?php

use App\Http\Controllers\Admin\AuthenticatedSessionController as AdminSessionController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BuyerDashboardController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Freelancer\DashboardController as FreelancerDashboardController;
use App\Http\Controllers\Freelancer\ListingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderMessageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::redirect('/landing', '/')->name('landing');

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

Route::middleware(['auth', 'role:buyer,freelancer'])->get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::middleware(['auth', 'role:buyer,freelancer'])->group(function (): void {
    Route::get('/orders/{order}/messages/stream', [OrderMessageController::class, 'stream'])->name('orders.messages.stream');
    Route::post('/orders/{order}/messages', [OrderMessageController::class, 'store'])->name('orders.messages.store');
});
Route::middleware(['auth', 'role:buyer,freelancer,admin'])->group(function (): void {
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/files/{activity}', [OrderController::class, 'download'])->name('orders.download');
    Route::post('/orders/{order}/{action}', [OrderController::class, 'update'])->name('orders.update');
});

Route::middleware(['auth', 'role:buyer'])->prefix('buyer')->name('buyer.')->group(function (): void {
    Route::get('/dashboard', [BuyerDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/messages', [OrderMessageController::class, 'index'])->name('messages');
    Route::get('/reviews', [BuyerDashboardController::class, 'reviews'])->name('reviews');
    Route::get('/settings', [BuyerDashboardController::class, 'settings'])->name('settings');
    Route::get('/listings', [BuyerDashboardController::class, 'listings'])->name('listings');
    Route::post('/listings/{listing}', [BuyerDashboardController::class, 'saveListing'])->name('listings.store');
    Route::delete('/listings/{listing}', [BuyerDashboardController::class, 'removeListing'])->name('listings.destroy');
});

Route::middleware(['auth', 'role:buyer'])->group(function (): void {
    Route::get('/checkout/{product}', [CheckoutController::class, 'show'])->whereNumber('product')->name('checkout.show');
    Route::post('/checkout/{product}', [CheckoutController::class, 'store'])->whereNumber('product')->name('checkout.store');
    Route::get('/checkout/{order}/finish', [CheckoutController::class, 'finish'])->name('checkout.finish');
    Route::get('/checkout/{order}/unfinish', [CheckoutController::class, 'unfinish'])->name('checkout.unfinish');
    Route::get('/checkout/{order}/error', [CheckoutController::class, 'error'])->name('checkout.error');
});

Route::middleware(['auth', 'role:freelancer'])->prefix('freelancer')->name('freelancer.')->group(function (): void {
    Route::get('/dashboard', [FreelancerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/messages', [OrderMessageController::class, 'index'])->name('messages');
    Route::get('/listings', [ListingController::class, 'index'])->name('listings');
    Route::resource('listings', ListingController::class)->only(['create', 'store', 'edit', 'update']);
    Route::get('/reviews', [FreelancerDashboardController::class, 'reviews'])->name('reviews');
    Route::get('/settings', [FreelancerDashboardController::class, 'settings'])->name('settings');
});

Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.dashboard');
