<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ContactController;  // ContactController を追記

Route::get('/', function () {
    return view('welcome');
});

// お問い合わせフォームの表示
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');

// データを受け取って送信して結果表示
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
