<?php

use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::view('/registro', 'auth.register')->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.store');
    Route::view('/iniciar-sesion', 'auth.login')->name('login');
    Route::post('/iniciar-sesion', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.store');
});

Route::post('/cerrar-sesion', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::view('/catalogo', 'catalog.index')->name('catalog.index');
Route::view('/creditos-imagenes', 'catalog.image-credits')->name('images.credits');

Route::get('/catalogo/{product:sku}', function (Product $product) {
    return view('catalog.show', ['product' => $product->loadMissing('category')]);
})->name('catalog.show');

Route::prefix('administracion')->name('admin.')->middleware(['auth', 'can:manage-products'])->group(function () {
    Route::resource('productos', AdminProductController::class)
        ->only(['index', 'store', 'destroy'])
        ->parameters(['productos' => 'product'])
        ->names('products');
});

Route::get('/carrito', [CartController::class, 'index'])->block()->name('cart.index');
Route::post('/carrito', [CartController::class, 'store'])->block()->name('cart.store');
Route::put('/carrito/{product:sku}', [CartController::class, 'update'])->block()->name('cart.update');
Route::delete('/carrito/{productId}', [CartController::class, 'destroy'])
    ->whereNumber('productId')
    ->block()
    ->name('cart.destroy');

Route::middleware('auth')->group(function () {
    Route::get('/pedido', [OrderController::class, 'create'])->block()->name('orders.create');
    Route::post('/pedido', [OrderController::class, 'store'])->block()->name('orders.store');
    Route::get('/pedidos/{order}', [OrderController::class, 'show'])->name('orders.show');
});

Route::get('/demo/livewire', function () {
    abort_unless(app()->environment(['local', 'testing']), 404);

    return view('livewire-demo');
})->name('demo.livewire');
