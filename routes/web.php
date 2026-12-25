

<?php

use Illuminate\Support\Facades\Route;

use App\Models\Product;
use App\Models\Category;
use App\Models\Customer;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;


// HOME
Route::get('/', function () {
    return redirect()->route('shop');
});


// DASHBOARD
Route::get('/dashboard', function () {
    return view('dashboard', [
        'products' => Product::count(),
        'categories' => Category::count(),
        'customers' => Customer::count(),
    ]);
})->name('dashboard');


// ADMIN - PRODUCT MANAGEMENT
Route::resource('products', ProductController::class)
    ->except(['show']);


// ADMIN - CATEGORY MANAGEMENT
Route::resource('categories', CategoryController::class);


// ADMIN - CUSTOMER MANAGEMENT
Route::resource('customers', CustomerController::class);


// ADMIN - ORDER MANAGEMENT
Route::resource('orders', OrderController::class);


// SHOP - CUSTOMER SHOPPING PAGE
Route::get('/shop', [ShopController::class, 'index'])
    ->name('shop');


// SHOP - PRODUCT DETAILS
Route::get('/shop/product/{product}', [ShopController::class, 'show'])
    ->name('shop.products.show');


// CART - SHOPPING CART
Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/cart/add/{product}', [CartController::class, 'store'])
    ->name('cart.store');

Route::patch('/cart/update/{product}', [CartController::class, 'update'])
    ->name('cart.update');

Route::delete('/cart/remove/{product}', [CartController::class, 'destroy'])
    ->name('cart.destroy');

Route::delete('/cart/clear', [CartController::class, 'clear'])
    ->name('cart.clear');

// CHECKOUT
Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('checkout.index');

Route::post('/checkout', [CheckoutController::class, 'store'])
    ->name('checkout.store');