<?php

// use App\Http\Controllers\AuthController;
use App\Http\Controllers\{DashboardController, OrderController, ProductController, CustomerController, ProductTypeController, AuthController};
use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Api\BookController;
// use App\Models\Book;


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class,'showLogin'])->name('login');
    Route::post('/login', [AuthController::class,'login']);
});

Route::post('/logout',[AuthController::class,'logout'])->name('logout')->middleware('auth');

Route::middleware(['web','auth'])->group(function () {

    // Route::resource('books', BookController::class)->except(['create', 'edit']);

    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');



Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');



Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
Route::get('/orders/search', [OrderController::class, 'search'])->name('orders.search'); // ajax
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/success', [OrderController::class, 'success'])->name('orders.success');



Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');



Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
Route::get('/customers/{customer}/invoice/pdf', [CustomerController::class, 'invoicePdf'])
    ->name('customers.invoice.pdf');



    
Route::get('/product-types', [ProductTypeController::class, 'index'])->name('product_types.index');
Route::post('/product-types', [ProductTypeController::class, 'store'])->name('product_types.store');
Route::delete('/product-types/{productType}', [ProductTypeController::class, 'destroy'])->name('product_types.destroy');


Route::patch('/products/{product}/archive', [ProductController::class,'archive'])->name('products.archive');
Route::patch('/products/{product}/restore', [ProductController::class,'restore'])->name('products.restore');



Route::get('/product-types', [ProductTypeController::class, 'index'])->name('product_types.index');
Route::post('/product-types', [ProductTypeController::class, 'store'])->name('product_types.store');

Route::patch('/product-types/{productType}/archive', [ProductTypeController::class,'archive'])->name('product_types.archive');
Route::patch('/product-types/{productType}/restore', [ProductTypeController::class,'restore'])->name('product_types.restore');


// routes/web.php
Route::get('/customers/{customer}/exchange/{product}', [CustomerController::class, 'exchangeForm'])
    ->name('customers.exchangeForm');

Route::post('/customers/{customer}/exchange/{product}', [CustomerController::class, 'exchange'])
    ->name('customers.exchange');


// logout
});

// Optional: make dashboard default after auth
Route::get('/', fn() => redirect()->route('dashboard'));

