<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// CreativeHub Landing Page
Route::get('/landing', function () {
    return view('landing.index');
})->name('landing');

Route::get('/products', function () {
    return view('products.index');
})->name('products.index');

Route::get('/products/{id}', function ($id) {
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

    return view('products.show', [
        'product' => $products[$id],
    ]);
})->name('products.show');


// Halaman Checkout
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


// Proses pengiriman Checkout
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


Route::get('/users/{id}', function ($id) {
    $users = [
        1 => [
            'name' => 'Creative Studio',
            'role' => 'Graphic Designer',
            'description' => 'Menyediakan layanan desain kreatif untuk kebutuhan personal maupun bisnis.',
            'location' => 'Surabaya, Indonesia',
            'skills' => ['Graphic Design', 'Branding', 'Illustration'],
        ],
        2 => [
            'name' => 'Motion Creator',
            'role' => 'Motion Graphic Designer',
            'description' => 'Membuat animasi dan motion graphic untuk kebutuhan konten digital.',
            'location' => 'Malang, Indonesia',
            'skills' => ['Motion Graphics', 'Video Editing', 'Animation'],
        ],
    ];

    abort_unless(isset($users[$id]), 404);

    return view('users.show', [
        'user' => $users[$id],
    ]);
})->name('users.show');

Route::get('/buyer/dashboard', function () {
    return view('buyer.dashboard');
})->name('buyer.dashboard');

Route::get('/buyer/messages', function () {
    return view('buyer.messages');
})->name('buyer.messages');

Route::get('/buyer/reviews', function () {
    return view('buyer.reviews');
})->name('buyer.reviews');

Route::get('/buyer/settings', function () {
    return view('buyer.settings');
})->name('buyer.settings');

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/buyer/listings', function () {
    return view('buyer.listings');
})->name('buyer.listings');