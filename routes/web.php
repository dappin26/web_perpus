<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ReturnBookController;
use App\Models\Book;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home route
Route::get('/', function () {
    return view('index');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    // Login Routes
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    // Registration Routes
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Admin Login (legacy route)
    Route::get('/admin/login', function () {
        return redirect()->route('login');
    })->name('admin.login');

    Route::post('/admin/login', function (Request $request) {
        // Redirect to the new login controller
        return app(AuthController::class)->login($request);
    })->name('admin.login.submit');

    // User Login (legacy route)
    Route::get('/user/login', function () {
        return redirect()->route('login');
    })->name('user.login');

    Route::post('/user/login', function (Request $request) {
        // Redirect to the new login controller
        return app(AuthController::class)->login($request);
    })->name('user.login.submit');
});

// Logout Route
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::post('/admin/logout', [AuthController::class, 'logout'])->middleware('auth')->name('admin.logout');
Route::post('/user/logout', [AuthController::class, 'logout'])->middleware('auth')->name('user.logout');

// Admin Routes - Notice we're using 'auth' and AdminMiddleware class, not 'admin' string
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/dashboard', [LoanController::class, 'adminIndex'])->name('admin.dashboard');
    
    // Katalog Admin
    Route::get('/katalog', [BookController::class, 'adminKatalog'])->name('admin.katalog');
    Route::get('/buku/{id}', [BookController::class, 'show'])->name('admin.buku.detail');
    
    // Peminjaman Management
    Route::get('/peminjaman', [App\Http\Controllers\LoanController::class, 'adminPeminjaman'])->name('admin.peminjaman');
    Route::post('/peminjaman/{id}/approve', [App\Http\Controllers\LoanController::class, 'approve'])->name('admin.peminjaman.approve');
    Route::post('/peminjaman/{id}/reject', [App\Http\Controllers\LoanController::class, 'reject'])->name('admin.peminjaman.reject');
    Route::post('/peminjaman/{id}/return', [App\Http\Controllers\LoanController::class, 'return'])->name('admin.peminjaman.return');
    Route::get('/peminjaman/refresh', [App\Http\Controllers\LoanController::class, 'adminPeminjaman'])->name('admin.peminjaman.refresh');
    
    // Pengembalian Management
    Route::get('/pengembalian', [App\Http\Controllers\LoanController::class, 'adminPengembalian'])->name('admin.pengembalian');
    Route::post('/pengembalian/quick/{id}', [ReturnBookController::class, 'quickReturn'])->name('admin.pengembalian.quick');
    Route::resource('/return-books', ReturnBookController::class, ['as' => 'admin']);
    
    // Riwayat Management
    Route::get('/riwayat', [App\Http\Controllers\LoanController::class, 'adminRiwayat'])->name('admin.riwayat');
    
    // Book Management
    Route::post('/buku/tambah', [BookController::class, 'store'])->name('admin.buku.tambah');
    Route::get('/buku/{id}/edit', [BookController::class, 'edit'])->name('admin.buku.edit');
    Route::post('/buku/{id}/update', [BookController::class, 'update'])->name('admin.buku.update');
    Route::post('/buku/{id}/delete', [BookController::class, 'destroy'])->name('admin.buku.delete');
});

// Public and Authenticated User Routes
Route::get('/katalog-buku', [BookController::class, 'katalog'])->name('katalog.buku');
Route::get('/buku/{id}', [BookController::class, 'show'])->name('buku.detail');

// Student only routes - Notice we're using StudentMiddleware class, not 'student' string
Route::middleware(['auth', \App\Http\Middleware\StudentMiddleware::class])->group(function () {
    // Peminjaman Buku
    Route::get('/peminjaman', [LoanController::class, 'index'])->name('peminjaman.form');
    Route::post('/peminjaman', [LoanController::class, 'store'])->name('peminjaman.store');
    Route::get('/peminjaman/sukses', [LoanController::class, 'success'])->name('peminjaman.sukses');
    Route::get('/peminjaman/buku/{id}', [LoanController::class, 'directBorrow'])->name('peminjaman.direct');
    
    // Riwayat Peminjaman Pengguna
    Route::get('/riwayat-peminjaman', [LoanController::class, 'userHistory'])->name('user.history');
});