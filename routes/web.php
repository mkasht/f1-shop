<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Авторизация
Auth::routes(['verify' => true]);

// ================= ПУБЛИЧНЫЕ МАРШРУТЫ =================
Route::get('/', [App\Http\Controllers\WebController::class, 'index'])->name('index');
Route::get('/catalog', [App\Http\Controllers\WebController::class, 'catalog'])->name('catalog');
Route::get('/movie/{id}', [App\Http\Controllers\WebController::class, 'cart'])->name('cart'); // Страница фильма
Route::get('/session/{id}/seats', [App\Http\Controllers\WebController::class, 'checkout'])->name('checkout'); // Выбор мест

Route::get('/about', function () {
    return view('about');
})->name('about');

// ================= БРОНИРОВАНИЕ =================
    Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/booking/store', [App\Http\Controllers\WebController::class, 'storeBooking'])->name('booking.store');
    Route::get('/booking/success/{id}', [App\Http\Controllers\WebController::class, 'orderSuccess'])->name('order_success');
});

// ================= ПРОФИЛЬ ПОЛЬЗОВАТЕЛЯ =================
// Профиль
    Route::middleware('auth')->group(function () {
    Route::get('/profile', [App\Http\Controllers\WebController::class, 'profile'])->name('profile');
    Route::put('/profile/update', [App\Http\Controllers\WebController::class, 'updateProfile'])->name('profile.update');
});

// === АДМИН-ПАНЕЛЬ ===
    Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [App\Http\Controllers\WebController::class, 'admin'])->name('index');
    
    // Жанры
    Route::post('/genre/add', [App\Http\Controllers\WebController::class, 'addGenre'])->name('genre.add');
    Route::delete('/genre/{id}', [App\Http\Controllers\WebController::class, 'deleteGenre'])->name('genre.delete');
    
    // Фильмы
    Route::post('/movie/add', [App\Http\Controllers\WebController::class, 'addMovie'])->name('movie.add');
    Route::post('/movie/{id}/update', [App\Http\Controllers\WebController::class, 'updateMovie'])->name('movie.update');
    Route::delete('/movie/{id}', [App\Http\Controllers\WebController::class, 'deleteMovie'])->name('movie.delete');
    
    // Залы
    Route::post('/hall/add', [App\Http\Controllers\WebController::class, 'addHall'])->name('hall.add');
    Route::delete('/hall/{id}', [App\Http\Controllers\WebController::class, 'deleteHall'])->name('hall.delete');
    
    // Сеансы
    Route::post('/session/add', [App\Http\Controllers\WebController::class, 'addSession'])->name('session.add');
    Route::delete('/session/{id}', [App\Http\Controllers\WebController::class, 'deleteSession'])->name('session.delete');

    // Выбор мест и бронирование
    Route::get('/session/{id}/seats', [App\Http\Controllers\WebController::class, 'checkout'])->name('checkout');
    Route::post('/booking/store', [App\Http\Controllers\WebController::class, 'storeBooking'])->name('booking.store');
    
});

// ================= YOOKASSA WEBHOOK (если нужен) =================
Route::post('/payment/webhook', [App\Http\Controllers\OrderController::class, 'webhook'])
    ->name('payment.webhook')
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);