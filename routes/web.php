<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// routes/web.php

// ... 既存のRoute::get('/', ...)などの下に追記 ...

// 1. 商品登録フォームを表示するためのURL
Route::get('/products/create', [App\Http\Controllers\ProductController::class, 'create']);

// 2. フォームから送られたデータを保存するためのURL
Route::post('/products', [App\Http\Controllers\ProductController::class, 'store']);

// 【追記】商品を編集するためのフォームを表示するルート
Route::get('/products/{product}/edit', [App\Http\Controllers\ProductController::class, 'edit']);

// 【追記】フォームから送信されたデータで更新処理を行うルート
Route::put('/products/{product}', [App\Http\Controllers\ProductController::class, 'update']);


require __DIR__.'/auth.php';
