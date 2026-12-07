
<?php

use App\Http\Controllers\Admin\AuthenticatedSessionController as AdminSessionController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BuyerDashboardController;
use App\Http\Controllers\Freelancer\DashboardController as FreelancerDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ==============================
// HALAMAN UTAMA
// ==============================

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/landing', function () {
    return view('landing.index');
})->name('landing');

// ==============================
// PRODUCTS
// ==============================

Route::resource('products', ProductController::class)
    ->only(['index', 'show']);

// ==============================
// USERS
// ==============================

Route::get('/people', [UserController::class, 'index'])
    ->name('users.index');

Route::get('/users/{id}', [UserController::class, 'show'])
    ->name('users.show');

// ==============================
// AUTHENTICATION
// ==============================

Route::middleware('guest')->group(function (): void {

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('login.store');

    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->name('register.store');

    Route::get('/admin/login', [AdminSessionController::class, 'create'])
        ->name('admin.login');

    Route::post('/admin/login', [AdminSessionController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('admin.login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// ==============================
// CHECKOUT
// ==============================

Route::get('/checkout/{id}', function ($id) {

    $products = [
        1 => [
            'name' => 'Graphic Design',
            'description' => 'Desain visual untuk kebutuhan brand dan bisnis.',
            'price' => 'Rp150.000',
        ],
        2 => [
            'name' => 'Video Editing',
            'description' => 'Editing video kreatif dan profesional.',
            'price' => 'Rp200.000',
        ],
        3 => [
            'name' => 'Motion Graphics',
            'description' => 'Animasi visual untuk konten digital.',
            'price' => 'Rp250.000',
        ],
        4 => [
            'name' => 'Social Media Design',
            'description' => 'Desain konten untuk media sosial.',
            'price' => 'Rp100.000',
        ],
    ];

    abort_unless(isset($products[$id]), 404);

    return view('checkout.index', [
        'product' => $products[$id],
    ]);

})->name('checkout.show');

Route::post('/checkout/{id}', function ($id) {

    $products = [
        1 => ['name' => 'Graphic Design'],
        2 => ['name' => 'Video Editing'],
        3 => ['name' => 'Motion Graphics'],
        4 => ['name' => 'Social Media Design'],
    ];

    abort_unless(isset($products[$id]), 404);

    request()->validate([
        'nama' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'catatan' => 'nullable|string|max:1000',
    ]);

    return redirect()
        ->route('checkout.show', $id)
        ->with('success', 'Pesanan berhasil dikirim! Silakan tunggu informasi selanjutnya.');

})->name('checkout.store');

// ==============================
// BUYER DASHBOARD
// ==============================

Route::middleware(['auth', 'role:buyer'])
    ->prefix('buyer')
    ->name('buyer.')
    ->group(function (): void {

        Route::get('/dashboard', [BuyerDashboardController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/messages', function () {
            return view('buyer.messages');
        })->name('messages');

        Route::get('/reviews', function () {
            return view('buyer.reviews');
        })->name('reviews');

        Route::get('/settings', function () {
            return view('buyer.settings');
        })->name('settings');

        Route::get('/listings', function () {
            return view('buyer.listings');
        })->name('listings');
    });

// ==============================
// FREELANCER DASHBOARD
// ==============================

Route::get('/freelancer/dashboard', [
    FreelancerDashboardController::class,
    'index'
])->middleware(['auth', 'role:freelancer'])
    ->name('freelancer.dashboard');

// ==============================
// ADMIN DASHBOARD
// ==============================

Route::get('/admin/dashboard', [
    AdminDashboardController::class,
    'index'
])->middleware(['auth', 'role:admin'])
    ->name('admin.dashboard');
