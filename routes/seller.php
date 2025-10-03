<?php


use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\SellerController;

Route::prefix(LaravelLocalization::setLocale())->middleware(['localeSessionRedirect', 'localizationRedirect', 'localeViewPath'])->group(function () {
 Route::prefix('seller')->middleware('guest:seller')->group(function () {
    Route::match(['get', 'post'], '/register', [App\Http\Controllers\Seller\Auth\RegisterController::class, 'register'])->name('seller.register');
    Route::match(['get', 'post'], '/login', [App\Http\Controllers\Seller\Auth\LoginController::class, 'login'])->name('seller.login');
});

    Route::prefix('seller')->middleware('auth:seller')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Seller\DashboardController::class, 'dashboard'])->name('seller.dashboard');
        Route::get('/category', [App\Http\Controllers\Seller\CategoryController::class, 'index'])->name('seller.category');
        Route::get('/cart', [App\Http\Controllers\Seller\CartController::class, 'index'])->name('seller.cart.index');
        Route::get('/cart/show/{id}', [App\Http\Controllers\Seller\CartController::class, 'show'])->name('seller.cart.show');
        Route::get('/orders', [App\Http\Controllers\Seller\OrderController::class, 'index'])->name('seller.orders');
        Route::post('/changeStatus/{id}', [App\Http\Controllers\Seller\OrderController::class, 'changeStatus'])->name('seller.orders.changeStatus');

        /* -------------------------------------------------  Product  ------------------------------------------------- */
        Route::get('/sub_category', [App\Http\Controllers\Seller\SubCategoryController::class, 'index'])->name('seller.sub_category');
        Route::get('/products', [App\Http\Controllers\Seller\ProductController::class, 'index'])->name('seller.products.index');
        Route::get('/products/create', [App\Http\Controllers\Seller\ProductController::class, 'create'])->name('seller.products.create');
        Route::post('/products/store', [App\Http\Controllers\Seller\ProductController::class, 'store'])->name('seller.products.store');
        Route::get('/products/show/{product}', [App\Http\Controllers\Seller\ProductController::class, 'show'])->name('seller.products.show');
        Route::get('/products/edit/{product}', [App\Http\Controllers\Seller\ProductController::class, 'edit'])->name('seller.products.edit');
        Route::patch('/products/update/{product}', [App\Http\Controllers\Seller\ProductController::class, 'update'])->name('seller.products.update');
        Route::delete('/products/destroy/{product}', [App\Http\Controllers\Seller\ProductController::class, 'destroy'])->name('seller.products.destroy');

        /* -------------------------------------------------  Coupon  ------------------------------------------------- */
        Route::get('/coupon', [App\Http\Controllers\Seller\CouponController::class, 'index'])->name('seller.coupon.index');
        Route::get('/coupon/create', [App\Http\Controllers\Seller\CouponController::class, 'create'])->name('seller.coupon.create');
        Route::post('/coupon/store', [App\Http\Controllers\Seller\CouponController::class, 'store'])->name('seller.coupon.store');
        Route::get('/coupon/show/{coupon}', [App\Http\Controllers\Seller\CouponController::class, 'show'])->name('seller.coupon.show');
        Route::get('/coupon/edit/{coupon}', [App\Http\Controllers\Seller\CouponController::class, 'edit'])->name('seller.coupon.edit');
        Route::patch('/coupon/update/{coupon}', [App\Http\Controllers\Seller\CouponController::class, 'update'])->name('seller.coupon.update');
        Route::delete('/coupon/destroy/{coupon}', [App\Http\Controllers\Seller\CouponController::class, 'destroy'])->name('seller.coupon.destroy');
        
        Route::get('getCategory/{sellerId}', [SellerController::class, 'category']);
        Route::get('subcategories/{categoryId}', [SellerController::class, 'subCategories']);

        /* -------------------------------------------------  Profile  ------------------------------------------------- */
        Route::get('/profile', [App\Http\Controllers\Seller\ProfileController::class, 'index'])->name('seller.profile.index');
        Route::get('/profile/edit', [App\Http\Controllers\Seller\ProfileController::class, 'edit'])->name('seller.profile.edit');
        Route::patch('/profile/update', [App\Http\Controllers\Seller\ProfileController::class, 'update'])->name('seller.profile.update');


        Route::post('/logout', [App\Http\Controllers\Seller\Auth\LoginController::class, 'logout'])->name('seller.logout');

    });
});
