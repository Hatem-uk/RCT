<?php

use App\Http\Controllers\Api\OperUserDetailsController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\AppDataController;
use App\Http\Controllers\AreaspaceController;
use App\Http\Controllers\BuildController;
use App\Http\Controllers\BuildtypeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ConditionController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\DesignAndSketchController;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\FloorController;
use App\Http\Controllers\FormSchemaController;
use App\Http\Controllers\GetServiceOrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HouseController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OldBuildingController;
use App\Http\Controllers\OpportunityController;
use App\Http\Controllers\OpportunityOrderController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\PartialPaymentsController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PreferableController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RawLandController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\ResidentialBuildingController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\SellerOrderController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SketchAndDesignController;
use App\Http\Controllers\SketchController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\TermsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WhoWeAreController;
use App\Http\Controllers\IntellectualPolicyController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\DeleveryPriceController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\ConfirmPasswordController;
use App\Http\Controllers\Auth\VerificationController;


Route::get('lang/{locale}', function ($locale) {
    if (! in_array($locale, ['en', 'ar'])) {
        abort(400);
    }

    session(['locale' => $locale]);

    return redirect()->back(); // redirect back to the previous page
});

if (!defined('PAGINATION_COUNT')) {
    define("PAGINATION_COUNT", 1);
}

Route::middleware(['guest:web'])->group(function () {
    // Login Routes
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);

    // Registration Routes
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);

    // Password Reset Routes
    Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

    // Email Verification Routes
    Route::get('email/verify', [VerificationController::class, 'show'])->name('verification.notice');
    Route::get('email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->name('verification.verify');
    Route::post('email/resend', [VerificationController::class, 'resend'])->name('verification.resend');

    // Password Confirmation Routes
    Route::get('password/confirm', [ConfirmPasswordController::class, 'showConfirmForm'])->name('password.confirm');
    Route::post('password/confirm', [ConfirmPasswordController::class, 'confirm']);
});

// Basic OTP generation and validation routes
Route::post('/generate-otp', [OtpController::class, 'generateOtp']);
Route::post('/validate-otp', [OtpController::class, 'validateOtp']);

// Advanced OTP routes with custom settings
Route::post('/generate-custom-otp', [OtpController::class, 'generateCustomOtp']);
Route::post('/validate-custom-otp', [OtpController::class, 'validateCustomOtp']);


Route::get('/privacy-policy', function () {
    return view('privacy');

});
  
Route::prefix(LaravelLocalization::setLocale())->middleware(['localeSessionRedirect', 'localizationRedirect', 'localeViewPath'])->group(function () {
 
    //-------------------------------------------delevery Routes--------------------------------
 Route::get('/terms', [TermsController::class, 'showFront']);
Route::get('/conditions', [ConditionController::class, 'showFront']);
Route::get('/whoWeAre', [WhoWeAreController::class, 'showFront']);
Route::get('/Intellectual_policy/front', [IntellectualPolicyController::class, 'showFront']);
    Route::resource('delevery_price', DeleveryPriceController::class);
    // Group routes that require 'admin' role



    Route::middleware(['auth:web', 'admin'])->group(function () {
    Route::resource('services', ServiceController::class)->names('services');

        Route::get('/users-oper/{user_id}/{opportunity_id}', [OperUserDetailsController::class, 'displayUsersOper'])->name('users-oper');
        Route::post('opportunities/{opportunity}/storePartialPayment', [OpportunityController::class, 'storePartialPayment'])->name('opportunities.storePartialPayment');

        Route::get('complexes', [ResidentialBuildingController::class, 'index'])->name('complexes.index');
        Route::get('complexes/create', [ResidentialBuildingController::class, 'create'])->name('complexes.create');
        Route::post('complexes', [ResidentialBuildingController::class, 'store'])->name('complexes.store');
        Route::get('complexes/{building}', [ResidentialBuildingController::class, 'show'])->name('complexes.show');
        Route::get('complexes/{building}/edit', [ResidentialBuildingController::class, 'edit'])->name('complexes.edit');
        Route::put('complexes/{building}', [ResidentialBuildingController::class, 'update'])->name('complexes.update');
        Route::delete('complexes/{building}', [ResidentialBuildingController::class, 'destroy'])->name('complexes.destroy');

        Route::resource('oldbuildings', OldBuildingController::class);
        Route::post('/oldbuildings/{id}/status', [OldBuildingController::class, 'updateStatus'])->name('oldBuilding.updateStatus');


        Route::get('/rawlands', [RawLandController::class, 'index'])->name('rawland.index');
        Route::get('/rawlands/create', [RawLandController::class, 'create'])->name('rawland.create');
        Route::post('/rawlands', [RawLandController::class, 'store'])->name('rawland.store');
        Route::get('/rawlands/{id}', [RawLandController::class, 'show'])->name('rawland.show');
        Route::get('/rawland/{id}/edit', [RawLandController::class, 'edit'])->name('rawland.edit');
        Route::put('/rawland/{id}', [RawLandController::class, 'update'])->name('rawland.update');
        Route::delete('/rawlands/{id}', [RawLandController::class, 'destroy'])->name('rawland.destroy');
        Route::post('/rawlands/{id}/status', [RawLandController::class, 'updateStatus'])->name('rawland.updateStatus');
        Route::get('/send-notifications/{id}/{type?}', [RawLandController::class, 'sendNotifications'])->name('sendNotifications');
        Route::post('/send-notifications', [RawLandController::class, 'storeNotifications'])->name('sendNotifications.post');
        Route::get('/notifications/create-with-file', [RawLandController::class, 'sendNotificationsALL'])->name('notifications');

        // Handle the notification form submission
        Route::post('/notifications/create-with-file', [RawLandController::class, 'sendNotificationToAllUsers'])->name('sendNotificationsALL.post');


        Route::resource('formschemas', FormSchemaController::class);
        Route::post('/formschemas', [FormSchemaController::class, 'store'])->name('formschema.store');

        Route::get('/formschemas', [FormSchemaController::class, 'index'])->name('formschema.index');
        Route::get('/formschemas/{id}', [FormSchemaController::class, 'show'])->name('formschema.show');
        Route::get('/formschema/{id}/edit', [FormSchemaController::class, 'edit'])->name('formschema.edit');

        Route::put('/formschema/{id}', [FormSchemaController::class, 'update'])->name('formschema.update');

        Route::post('/formschemas/{id}/status', [FormSchemaController::class, 'updateStatus'])->name('formschema.updateStatus');
        Route::delete('/formschemas/{id}', [FormSchemaController::class, 'destroy'])->name('formschema.destroy');
        // routes/web.php
        Route::get('/user/rawlands', [RawLandController::class, 'userRawLands'])->name('rawlands.user');
        Route::get('/user/oldbuildings', [OldBuildingController::class, 'useroldBuildings'])->name('oldbuildings.user');
        Route::get('/user/formschemas', [FormSchemaController::class, 'userFormschemas'])->name('formschemas.user');


        Route::get('designAndSketches', [DesignAndSketchController::class, 'index'])->name('designAndSketches.index');

        Route::get('designAndSketches/create', [DesignAndSketchController::class, 'create'])->name('designAndSketches.create');

        Route::post('designAndSketches', [DesignAndSketchController::class, 'store'])->name('designAndSketches.store');

        Route::get('designAndSketches/{id}', [DesignAndSketchController::class, 'show'])->name('designAndSketches.show');

        Route::get('designAndSketches/{id}/edit', [DesignAndSketchController::class, 'edit'])->name('designAndSketches.edit');

        Route::put('designAndSketches/{id}', [DesignAndSketchController::class, 'update'])->name('designAndSketches.update');

        Route::delete('designAndSketches/{id}', [DesignAndSketchController::class, 'destroy'])->name('designAndSketches.destroy');

        Route::get('sketchanddesign', [SketchAndDesignController::class, 'index'])->name('sketchanddesign.index');

        Route::get('sketchanddesign/create', [SketchAndDesignController::class, 'create'])->name('sketchanddesign.create');

        Route::post('sketchanddesign', [SketchAndDesignController::class, 'store'])->name('sketchanddesign.store');

        Route::get('sketchanddesign/{id}', [SketchAndDesignController::class, 'show'])->name('sketchanddesign.show');

        Route::get('sketchanddesign/{id}/edit', [SketchAndDesignController::class, 'edit'])->name('sketchanddesign.edit');

        Route::put('sketchanddesign/{id}', [SketchAndDesignController::class, 'update'])->name('sketchanddesign.update');

        Route::delete('sketchanddesign/{id}', [SketchAndDesignController::class, 'destroy'])->name('sketchanddesign.destroy');

        Route::resource('sketches', SketchController::class);
        Route::resource('preferables', PreferableController::class);

        Route::post('/opportunities', [OpportunityController::class, 'store'])->name('opportunities.store');
        Route::delete('/opportunities/{id}', [OpportunityController::class, 'destroy'])->name('opportunities.destroy');
        Route::resource('opportunities', OpportunityController::class);
        Route::get('/houses/index', [HouseController::class, 'index'])->name('houses.index');
        // Add more routes that require 'admin' access here

        Route::get('/houses/create', [HouseController::class, 'create'])->name('houses.create');
        Route::get('/houses/show/{id}', [HouseController::class, 'show'])->name('houses.show');
        Route::get('/houses/edit/{id}/edit', [HouseController::class, 'edit'])->name('houses.edit');
        Route::put('/houses/update/{id}', [HouseController::class, 'update'])->name('houses.update');
        Route::delete('/houses/delete/{id}', [HouseController::class, 'destroy'])->name('houses.destroy');
        Route::get('/houses/download/{file}/{id}', [HouseController::class, 'download'])->name('houses.download');


        Route::get('/houses/pending', [HouseController::class, 'pending'])->name('houses.pending');
        Route::get('/houses/approved', [HouseController::class, 'approved'])->name('houses.approved');
        Route::patch('/houses/{house}/approve', [HouseController::class, 'approve'])->name('houses.approve');


  Route::get('dashboard', [HomeController::class, 'index'])->name('home');

        Route::resource('dashboard/roles', RoleController::class);
        Route::resource('dashboard/permissions', PermissionController::class);
        Route::resource('who-we-are', WhoWeAreController::class);
        Route::resource('Intellectual_policy', IntellectualPolicyController::class);

        Route::resource('dashboard/users', UserController::class);
        Route::get('dashboard/all-terms', [TermsController::class, 'index'])->name('all-terms.index');
        Route::post('dashboard/all-terms', [TermsController::class, 'store'])->name('all-terms.store');
        Route::get('dashboard/all-terms/create', [TermsController::class, 'create',])->name('all-terms.create');
        Route::get('dashboard/all-terms/{terms}', [TermsController::class, 'show'])->name('all-terms.show');

        Route::get('dashboard/all-terms/{terms}/edit', [TermsController::class, 'edit',])->name('all-terms.edit');
        Route::prefix('dashboard')->group(function () {
            Route::put('all-terms/{terms}', [TermsController::class, 'update'])->name('all-terms.update');
            Route::delete('all-terms/{terms}', [TermsController::class, 'destroy'])->name('all-terms.destroy');

            Route::resource('receipts', ReceiptController::class);
            Route::resource('orders', OrderController::class);
            // Correct resource route for service orders
            Route::resource('service_orders', GetServiceOrderController::class)->parameters([
                'service_orders' => 'order'
            ]);

// If "desginAndSketch" is a method inside GetServiceOrderController, use a single route instead
            Route::get('desginAndSketch_orders', [GetServiceOrderController::class, 'desginAndSketch'])
                ->name('desginAndSketch_orders.index');
            Route::get('desginAndSketch_orders/{id}', [GetServiceOrderController::class, 'showDesginAndSketch'])
                ->name('desginAndSketch_orders.showDesginAndSketch');

//            Route::get('all_orders', [AllOrderController::class, 'index'])->name('all_orders.index');
            Route::resource('notifications', NotificationController::class);
            Route::resource('designs', DesignController::class);
            Route::resource('conditions', ConditionController::class);
            Route::resource('complexes', ResidentialBuildingController::class);
            Route::get('complexes/{building}', [ResidentialBuildingController::class, 'show'])->name('complexes.show');
            Route::get('complexes/{building}/edit', [ResidentialBuildingController::class, 'edit'])->name('complexes.edit');
            Route::delete('complexes/{building}', [ResidentialBuildingController::class, 'destroy'])->name('complexes.destroy');

            Route::resource('clients', ClientController::class);
            Route::resource('buildtypes', BuildtypeController::class);
            Route::get('delete-not/{uuid}', [NotificationController::class, 'delete_not'])->name('delete-not');

            Route::get('all-app-data', [AppDataController::class, 'index'])->name('all-app-data.index');
            Route::post('all-app-data', [AppDataController::class, 'store'])->name('all-app-data.store');
            Route::get('all-app-data/create', [AppDataController::class, 'create'])->name('all-app-data.create');
            Route::get('all-app-data/{appData}', [AppDataController::class, 'show'])->name('all-app-data.show');
            Route::get('all-app-data/{appData}/edit', [AppDataController::class, 'edit'])->name('all-app-data.edit');
            Route::put('all-app-data/{appData}', [AppDataController::class, 'update'])->name('all-app-data.update');
            Route::delete('all-app-data/{appData}', [AppDataController::class, 'destroy'])->name('all-app-data.destroy');

            Route::resource('areaspaces', AreaspaceController::class);
            Route::resource('builds', BuildController::class);
            Route::resource('floors', FloorController::class);
            // oldbuildings routes that require 'admin' access here

            Route::get('/oldbuildings/{id}/edit', [OldBuildingController::class, 'edit'])->name('oldbuildings.edit');
            Route::put('/oldbuildings/{id}', [OldBuildingController::class, 'update'])->name('oldbuildings.update');
            // houses routes that require 'admin' access here

            Route::post('/houses', [HouseController::class, 'store'])->name('houses.store');
            Route::post('/houses/{id}/status', [HouseController::class, 'updateStatus'])->name('houses.updateStatus');

            /* -------------------------------------------------  Category  ------------------------------------------------- */
            Route::resource('category', CategoryController::class);

            /* -------------------------------------------------  Sub Category  ------------------------------------------------- */
            Route::resource('sub_category', SubCategoryController::class);

            /* -------------------------------------------------  Country  ------------------------------------------------- */
            Route::resource('country', CountryController::class);

            /* -------------------------------------------------  City  ------------------------------------------------- */
            Route::resource('city', CityController::class);

            /* -------------------------------------------------  Seller  ------------------------------------------------- */
            Route::resource('sellers', SellerController::class);

            /* -------------------------------------------------  Product  ------------------------------------------------- */
            Route::resource('products', ProductController::class);

            /* -------------------------------------------------  Slider  ------------------------------------------------- */
            Route::resource('sliders', SliderController::class);

            /* -------------------------------------------------  Coupon  ------------------------------------------------- */
            Route::resource('coupons', CouponController::class);

            /* -------------------------------------------------  Seller Orders  ------------------------------------------------- */
            Route::get('seller-orders', [SellerOrderController::class, 'index'])->name('web.orders.index');
            Route::get('/seller-orders/show/{id}', [App\Http\Controllers\SellerOrderController::class, 'show'])->name('web.seller-orders.show');

            /* -------------------------------------------------  Seller Cart  ------------------------------------------------- */
            Route::get('/seller-cart', [App\Http\Controllers\SellerCartController::class, 'index'])->name('web.cart.index');
            Route::get('/seller-cart/show/{id}', [App\Http\Controllers\SellerCartController::class, 'show'])->name('web.cart.show');

            /* -------------------------------------------------  Seller Orders  ------------------------------------------------- */
            Route::get('opportunity_order', [OpportunityOrderController::class, 'index'])->name('opportunity_order.index');
            Route::get('opportunity_order/{id}', [OpportunityOrderController::class, 'show'])->name('opportunity_order.show');

            /* -------------------------------------------------  Seller Orders  ------------------------------------------------- */
            Route::get('invoices', [InvoiceController::class, 'index'])->name('invoices.index');
            Route::get('getCategory/{sellerId}', [SellerController::class, 'category']);
            Route::get('subcategories/{categoryId}', [SellerController::class, 'subCategories']);


            Route::get('partial-payments/{id}/{type?}', [PartialPaymentsController::class, 'index'])->name('partial-payments');
            Route::post('partial-payments/{id?}/{type?}', [PartialPaymentsController::class, 'store'])->name('partial-payments.store');
        });

        Route::get('/rct/home', [ClientController::class, 'showFront'])->name('front');
        Route::post('logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

    });

});
Route::get('/optimize', function () {
    \Illuminate\Support\Facades\Artisan::call('optimize:clear');
    return "optimize";
});
Route::get('/', [ClientController::class, 'showFront']);


Route::get('/payment/success', [PaymentController::class, 'paymentSuccess'])->name('payment.success');
Route::post('/payment/callback', [PaymentController::class, 'paymentCallback'])->name('payment.callback');

// Contact form routes
Route::post('/contact/send', [\App\Http\Controllers\ContactController::class, 'send'])->name('contact.send');