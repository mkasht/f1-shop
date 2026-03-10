<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'home'])->name('home');
Route::get('/', [App\Http\Controllers\WebController::class, 'index'])->name('index');
Route::get('/catalog', [App\Http\Controllers\WebController::class, 'catalog'])->name('catalog');
Route::get('/cart/{id}', [App\Http\Controllers\WebController::class, 'cart'])->name('cart');

// Корзина (доступна без авторизации)
Route::get('/basket', [App\Http\Controllers\CartController::class, 'index'])->name('basket.index');
Route::post('/basket/add/{id}', [App\Http\Controllers\CartController::class, 'add'])->name('basket.add');
Route::patch('/basket/update/{id}', [App\Http\Controllers\CartController::class, 'update'])->name('basket.update');
Route::delete('/basket/remove/{id}', [App\Http\Controllers\CartController::class, 'remove'])->name('basket.remove');
Route::delete('/basket/clear', [App\Http\Controllers\CartController::class, 'clear'])->name('basket.clear');

// Оформление заказа и оплата (нужна авторизация)
Route::middleware(['auth'])->group(function () {
    Route::get('/checkout', [App\Http\Controllers\OrderController::class, 'checkout'])->name('checkout');
    Route::post('/order', [App\Http\Controllers\OrderController::class, 'store'])->name('order.store');
    Route::get('/payment/success', [App\Http\Controllers\OrderController::class, 'success'])->name('payment.success');
});

// Webhook от ЮКасса (без csrf-защиты)
Route::post('/payment/webhook', [App\Http\Controllers\OrderController::class, 'webhook'])
    ->name('payment.webhook')
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

// Профиль пользователя
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [App\Http\Controllers\WebController::class, 'profile'])->name('profile');
    Route::put('/profile', [App\Http\Controllers\WebController::class, 'updateProfile'])->name('profile.update');
});

// Админ-панель
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [App\Http\Controllers\WebController::class, 'admin'])->name('admin');
    Route::post('/addCategory', [App\Http\Controllers\WebController::class, 'addCategory'])->name('addCategory');
    Route::delete('/dellCategory', [App\Http\Controllers\WebController::class, 'dellCategory'])->name('dellCategory');
    Route::post('/addProduct', [App\Http\Controllers\WebController::class, 'addProduct'])->name('addProduct');
    Route::put('/updateProduct/{id}', [App\Http\Controllers\WebController::class, 'updateProduct'])->name('updateProduct');
    Route::delete('/deleteProduct/{id}', [App\Http\Controllers\WebController::class, 'deleteProduct'])->name('deleteProduct');
});
