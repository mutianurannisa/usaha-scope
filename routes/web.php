<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('beranda');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    // Onboarding profil usaha
    Route::get('/usaha/baru', [BusinessController::class, 'create'])->name('usaha.create');
    Route::post('/usaha', [BusinessController::class, 'store'])->name('usaha.store');

    Route::middleware('business')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/chatbot', [ChatbotController::class, 'reply'])->middleware('throttle:15,1')->name('chatbot.reply');

        Route::get('/usaha', [BusinessController::class, 'edit'])->name('usaha.edit');
        Route::put('/usaha', [BusinessController::class, 'update'])->name('usaha.update');

        Route::resource('transaksi', TransactionController::class)->except('show')->parameters(['transaksi' => 'id']);
        Route::resource('pengeluaran', ExpenseController::class)->except('show')->parameters(['pengeluaran' => 'id']);
        Route::resource('produk', ProductController::class)->except('show')->parameters(['produk' => 'id']);

        Route::get('/kesehatan', [HealthController::class, 'index'])->name('kesehatan');
        Route::post('/kesehatan/kuesioner', [HealthController::class, 'assessment'])->name('kesehatan.kuesioner');

        Route::get('/kuesioner', [SurveyController::class, 'create'])->name('kuesioner');
        Route::post('/kuesioner', [SurveyController::class, 'store'])->name('kuesioner.store');
        Route::get('/kuesioner/hasil', [SurveyController::class, 'hasil'])->name('kuesioner.hasil');
        Route::post('/kuesioner/{id}/kirim', [SurveyController::class, 'kirim'])->middleware('throttle:5,1')->name('kuesioner.kirim');

        Route::get('/rekomendasi', [RecommendationController::class, 'index'])->name('rekomendasi');
        Route::patch('/rekomendasi/{id}', [RecommendationController::class, 'update'])->name('rekomendasi.update');
    });
});
