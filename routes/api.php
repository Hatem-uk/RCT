<?php

use App\Http\Controllers\Api\AppDataController;
use App\Http\Controllers\Api\AreaspaceController;
use App\Http\Controllers\Api\AreaspaceOrdersController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BuildComplexesController;
use App\Http\Controllers\Api\BuildController;
use App\Http\Controllers\Api\BuildFloorsController;
use App\Http\Controllers\Api\BuildOrdersController;
use App\Http\Controllers\Api\BuildtypeController;
use App\Http\Controllers\Api\BuildtypeOrdersController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\ComplexController;
use App\Http\Controllers\Api\ConditionController;
use App\Http\Controllers\Api\CountryController;
use App\Http\Controllers\Api\CouponController;
use App\Http\Controllers\Api\DesignController;
use App\Http\Controllers\Api\DesignOrdersController;
use App\Http\Controllers\Api\FloorController;
use App\Http\Controllers\Api\FormSchemaController;
use App\Http\Controllers\Api\GetOrderController;
use App\Http\Controllers\Api\GoodListApiController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\OldBuildingController;
use App\Http\Controllers\Api\OperUserDetailsController;
use App\Http\Controllers\Api\OpportunityController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\OrderNotificationsController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Api\PreferableController;
use App\Http\Controllers\Api\PreferableOrdersController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProjectInfoController;
use App\Http\Controllers\Api\RawLandController;
use App\Http\Controllers\Api\ReceiptController;
use App\Http\Controllers\Api\ReceiptOrdersController;
use App\Http\Controllers\Api\ResidentialBuildingController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\SellerController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\ServiceUserController;
use App\Http\Controllers\Api\SketchAndDesignController;
use App\Http\Controllers\Api\SketchController;
use App\Http\Controllers\Api\SketchOrdersController;
use App\Http\Controllers\Api\SliderController;
use App\Http\Controllers\Api\SubCategoryController;
use App\Http\Controllers\Api\TermsController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\UserNotificationsController;
use App\Http\Controllers\Api\UserOrdersController;
use App\Http\Controllers\Api\WhoWeAreController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\HouseControllerApi;
use App\Http\Controllers\OtpController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocationDataController;
use App\Http\Controllers\Api\LocationOrderController;
use App\Http\Controllers\Api\DesignAndSketchController;
use App\Http\Controllers\Api\DeleveryPriceController;

Route::apiResource('location_orders', LocationOrderController::class);

Route::get('/users-oper/{user_id}/{opportunity_id}', [OperUserDetailsController::class, 'displayUsersOper']);


Route::get('/project-info', [ProjectInfoController::class, 'getProjectInfo'])->name('project-info');



/*------------------------------------------------------ // residentialbuilding--------------------*/

Route::apiResource('residentialbuilding', ResidentialBuildingController::class);


/*------------------------------------------------------ Auth Routes--------------------*/


Route::post('/login', [AuthController::class, 'login'])->name('api.login');
Route::post('/register', [AuthController::class, 'register'])->name('api.register');

Route::post('/update-fcm-token', [UserController::class, 'updateFcmToken'])->name('update-fcm-token');
Route::middleware('auth:sanctum')->get('/user', [UserController::class, 'getUser']);
Route::delete('/account/delete', [AuthController::class, 'deleteAccount'])->middleware('auth:sanctum');
/*------------------------------------------------------ // To send OTP for forget/reset--------------------*/
Route::post('/forgetPassword', [OtpController::class, 'sendOtpForPasswordReset']);  // To send OTP for forget/reset
Route::post('/resetPassword', [OtpController::class, 'resetPassword']);    // To validate OTP and reset phone number
// Basic OTP generation and validation routes
Route::post('/generate-otp', [OtpController::class, 'generateOtp']);
Route::post('/validate-otp', [OtpController::class, 'validateOtp']);
Route::post('/resend-otp', [OtpController::class, 'resendOtp']);
Route::post('/user/fcm-token', [UserController::class, 'updateFcmToken']);


// Advanced OTP routes with custom settings
Route::post('/generate-custom-otp', [OtpController::class, 'generateCustomOtp']);
Route::post('/validate-custom-otp', [OtpController::class, 'validateCustomOtp']);

// Role & Permission Routes
Route::apiResource('permissions', PermissionController::class);

Route::apiResource('roles', RoleController::class);



// Houses Routes
/*------------------------------------------------------ Houses Routes--------------------*/

Route::put('/houses/{id}', [HouseControllerApi::class, 'update'])->name('api.houses.update');
Route::delete('/houses/{id}', [HouseControllerApi::class, 'destroy'])->name('api.houses.destroy');
Route::patch('/houses/{id}/approve', [HouseControllerApi::class, 'approve'])->name('api.houses.approve');

/*------------------------------------------------------ Raw Land Routes--------------------*/

// Raw Land Routes
Route::get('/rawlands', [RawLandController::class, 'index'])->name('rawland.index');
Route::get('/rawlands/create', [RawLandController::class, 'create'])->name('rawland.create');
Route::get('/oldbuildings', [OldBuildingController::class, 'index'])->name('oldbuildings.index');
Route::get('/oldbuildings/create', [OldBuildingController::class, 'create'])->name('oldbuildings.create');
Route::get('/formschemas', [FormSchemaController::class, 'index'])->name('formschemas.index');
Route::get('/formschemas/create', [FormSchemaController::class, 'create'])->name('formschemas.create');



Route::get('/rawlands/{id}', [RawLandController::class, 'show'])->name('rawland.show');
Route::delete('/rawlands/{id}', [RawLandController::class, 'destroy'])->name('rawland.destroy');
Route::post('/rawlands/{id}/status', [RawLandController::class, 'updateStatus'])->name('rawland.updateStatus');

// Old Building Routes
Route::post('/oldbuildings/{id}/status', [OldBuildingController::class, 'updateStatus'])->name('oldbuilding.updateStatus');

// Form Schema Routes

Route::post('/formschemas/{id}/status', [FormSchemaController::class, 'updateStatus'])->name('formschemas.updateStatus');




Route::get('/all-notifications', [NotificationController::class, 'show_notifications'])->middleware('auth:sanctum');
Route::get('/test-not/{id}', [NotificationController::class, 'test_notifications']);

Route::post('/decline-admin-offe', [RawLandController::class, 'decline']);


Route::middleware(['set.locale' ])->group(function () {
    
     /* -------------------------------------------------  delevery-prices ------------------------------------------------- */

    Route::get('/delevery-prices', [DeleveryPriceController::class, 'index']);

 /* -------------------------------------------------  clients ------------------------------------------------- */

 Route::resource('clients', ClientController::class);

 /* -------------------------------------------------  Terms ------------------------------------------------- */

// Terms Routes
 Route::apiResource('all-terms', TermsController::class);
 /* -------------------------------------------------  Condition ------------------------------------------------- */

// Condition Routes
 Route::apiResource('conditions', ConditionController::class);
 /* -------------------------------------------------  who-we-are ------------------------------------------------- */

 Route::resource('who-we-are', WhoWeAreController::class);

/* -------------------------------------------------  Sliders  ------------------------------------------------- */
Route::controller(SliderController::class)->group(function () {
    Route::get('/sliders', 'index')->name('sliders.index');
});


  /* -------------------------------------------------  Seller  ------------------------------------------------- */
  Route::controller(SellerController::class)->group(function () {
    Route::get('/sellers', 'index')->name('seller.index');
});

  /* -------------------------------------------------  Seller  ------------------------------------------------- */
  Route::controller(SellerController::class)->group(function () {
    Route::get('/sellers/products', 'index')->name('seller.index');
});
    // =============================================
// Categories & Services
// =============================================
    Route::controller(CategoryController::class)->group(function () {
        Route::get('/categories', 'index')->name('categories.index');
    });

    Route::controller(SubCategoryController::class)->group(function () {
        Route::get('/sub_categories/{categoryId}', 'index')->name('sub_categories.index');
    });

    Route::controller(ServiceController::class)->group(function () {
        Route::get('/services', 'index')->name('services.index');
        Route::get('/serviceDetails', 'serviceDetails')->name('serviceDetails.index');
    });

    
    Route::controller(ProductController::class)->group(function () {
        Route::get('/products', 'index')->name('products.index');
    });
    Route::controller(ProductController::class)->group(function () {
        Route::get('/products/search', 'search')->name('products.search');
    });
    Route::get('/best-seller-products', [GetOrderController::class, 'bestSellerProduct']);


    Route::middleware('auth:sanctum')->group(function () {

    // =============================================
// Authentication & User Profile
// =============================================

Route::post('/reset-unread-count', [RawLandController::class, 'clearNotificationCount']);
  /* -------------------------------------------------  Seller  ------------------------------------------------- */
  Route::controller(SellerController::class)->group(function () {
    Route::get('/user/sellers', 'index')->name('seller.index');
});
Route::get('/user', function (Request $request) {
    return $request->user();
})->name('api.user');

// User management
Route::apiResource('users', UserController::class);
Route::put('/users/{user}/update', [AuthController::class, 'update'])->name('api.users.update');
Route::post('/users/update', [UserController::class, 'update']);

// User-related resources
Route::get('/users/{user}/orders', [UserOrdersController::class, 'index'])->name('users.orders.index');
Route::post('/users/{user}/orders', [UserOrdersController::class, 'store'])->name('users.orders.store');
Route::get('/users/{user}/notifications', [UserNotificationsController::class, 'index'])->name('users.notifications.index');
Route::post('/users/{user}/notifications', [UserNotificationsController::class, 'store'])->name('users.notifications.store');

// =============================================
// Opportunities & Transactions
// =============================================
Route::prefix('opportunities')->group(function () {
    Route::get('/', [OpportunityController::class, 'index']);
    Route::get('{opportunity}', [OpportunityController::class, 'show']);
    Route::post('/', [OpportunityController::class, 'store']);
    Route::put('{opportunity}', [OpportunityController::class, 'update']);
    Route::delete('{opportunity}', [OpportunityController::class, 'destroy']);
    Route::post('{opportunity}/partial-payment', [OpportunityController::class, 'storePartialPayment']);
});

Route::get('/opportunities/{id}/users', [TransactionController::class, 'getUsersByOpportunity'])->name('opportunities.users');
Route::get('/user/opportunities', [TransactionController::class, 'userOpportunities'])->name('user.opportunities');

// =============================================
// Design & Construction Management
// =============================================
Route::apiResource('designs', DesignController::class);
Route::apiResource('sketches', SketchController::class);
Route::resource('design-and-sketches', DesignAndSketchController::class);
Route::apiResource('sketch_and_designs', SketchAndDesignController::class);

// Design relationships
Route::get('/designs/{design}/orders', [DesignOrdersController::class, 'index'])->name('designs.orders.index');
Route::post('/designs/{design}/orders', [DesignOrdersController::class, 'store'])->name('designs.orders.store');

// Sketch relationships
Route::get('/sketches/{sketch}/orders', [SketchOrdersController::class, 'index'])->name('sketches.orders.index');
Route::post('/sketches/{sketch}/orders', [SketchOrdersController::class, 'store'])->name('sketches.orders.store');

// =============================================
// Building Management
// =============================================
Route::apiResource('complexes', ComplexController::class);
Route::apiResource('areaspaces', AreaspaceController::class);
Route::apiResource('builds', BuildController::class);
Route::apiResource('buildtypes', BuildtypeController::class);
Route::apiResource('floors', FloorController::class);

// Build relationships
Route::get('/builds/{build}/orders', [BuildOrdersController::class, 'index'])->name('builds.orders.index');
Route::post('/builds/{build}/orders', [BuildOrdersController::class, 'store'])->name('builds.orders.store');
Route::get('/builds/{build}/complexes', [BuildComplexesController::class, 'index'])->name('builds.complexes.index');
Route::post('/builds/{build}/complexes', [BuildComplexesController::class, 'store'])->name('builds.complexes.store');
Route::get('/builds/{build}/floors', [BuildFloorsController::class, 'index'])->name('builds.floors.index');
Route::post('/builds/{build}/floors', [BuildFloorsController::class, 'store'])->name('builds.floors.store');

// =============================================
// Order Management
// =============================================
Route::apiResource('orders', OrderController::class);
Route::get('/user/orders', [OrderController::class, 'userOrders']);
Route::get('/get_orders', [GetOrderController::class, 'orders']);
Route::get('/get_order', [GetOrderController::class, 'invoiceOrder']);

// Order relationships
Route::get('/orders/{order}/notifications', [OrderNotificationsController::class, 'index'])->name('orders.notifications.index');
Route::post('/orders/{order}/notifications', [OrderNotificationsController::class, 'store'])->name('orders.notifications.store');

// =============================================
// Payment & Financials
// =============================================
Route::post('/opportunity/pay/{id}/{count}', [TransactionController::class, 'pay']);
Route::post('/opportunity/callback', [TransactionController::class, 'paymentCallback']);
Route::get('/pay/{id?}', [PaymentController::class, 'pay']);

Route::get('/callback/{id}', [PaymentController::class, 'savePayments']);



// Receipt relationships
Route::get('/receipts/{receipt}/orders', [ReceiptOrdersController::class, 'index'])->name('receipts.orders.index');
Route::post('/receipts/{receipt}/orders', [ReceiptOrdersController::class, 'store'])->name('receipts.orders.store');

// =============================================
// Housing & Real Estate
// =============================================
Route::apiResource('houses', HouseControllerApi::class)->except(['index', 'show']);
Route::get('/houses', [HouseControllerApi::class, 'index'])->withoutMiddleware(['auth:sanctum']);
Route::get('/houses/{id}', [HouseControllerApi::class, 'show'])->name('api.houses.show');
Route::get('/user/houses', [HouseControllerApi::class, 'userHouses'])->name('houses.user');

// =============================================
// Location Data
// =============================================
Route::controller(CountryController::class)->group(function () {
    Route::get('/country', 'index')->name('country.index');
});

Route::controller(CityController::class)->group(function () {
    Route::get('/city/{countryId}', 'index')->name('city.index');
});



Route::controller(ServiceController::class)->group(function () {
    Route::get('/services', 'index')->name('services.index');
    Route::get('/serviceDetails', 'serviceDetails')->name('serviceDetails.index');
});

// =============================================
// Shopping & E-commerce
// =============================================
Route::prefix('cart')->middleware('auth:sanctum')->group(function () {
    Route::get('/', [CartController::class, 'getCart']);
    Route::post('add', [CartController::class, 'addItem']);
    Route::post('add_coupon', [CartController::class, 'addCouponToCart']);
    Route::delete('remove/{itemId}', [CartController::class, 'removeItem']);
    Route::delete('clear', [CartController::class, 'clearCart']);
    Route::delete('clearAllCart', [CartController::class, 'clearAllCart']);
});

Route::controller(ProductController::class)->group(function () {
    Route::get('/user/products', 'index')->name('products.index');
});

Route::controller(CouponController::class)->group(function () {
    Route::get('/coupons/{sellerId}', 'index')->name('coupons.index');
});
// =============================================
// Assets & Inventory
// =============================================
Route::apiResource('receipts', ReceiptController::class);
Route::apiResource('good-list', GoodListApiController::class);

// =============================================
// Operational Data
// =============================================
Route::prefix('oper-user-details')->group(function () {
    Route::get('/', [OperUserDetailsController::class, 'index']);
    Route::get('/{id}', [OperUserDetailsController::class, 'show']);
    Route::post('/', [OperUserDetailsController::class, 'store']);
    Route::put('/{id}', [OperUserDetailsController::class, 'update']);
    Route::delete('/{id}', [OperUserDetailsController::class, 'destroy']);
});

// =============================================
// Application Data
// =============================================
Route::apiResource('all-app-data', AppDataController::class);
Route::apiResource('preferables', PreferableController::class);
Route::apiResource('notifications', NotificationController::class);

// =============================================
// Forms & Schemas
// =============================================
Route::resource('formschemas', FormSchemaController::class);
Route::get('/user/formschemas', [FormSchemaController::class, 'userFormschemas'])->name('formschemas.user');

// =============================================
// Raw Land Management
// =============================================
Route::post('/rawlands', [RawLandController::class, 'store'])->name('rawland.store');
Route::get('/user/rawlands', [RawLandController::class, 'userRawLands'])->name('rawlands.user');
Route::post('/delete-user-asset', [RawLandController::class, 'deleteUserAsset']);
Route::post('/accept-admin-offer', [RawLandController::class, 'accept']);

// =============================================
// Historical Buildings
// =============================================
Route::resource('oldbuildings', OldBuildingController::class);
Route::get('/user/oldbuildings', [OldBuildingController::class, 'useroldBuildings'])->name('oldbuildings.user');

// =============================================
// Service Users
// =============================================
Route::resource('serviceUsers', ServiceUserController::class);

    });


});

// Store Location Data for a specific Cart
Route::post('carts/{cartId}/location-data', [LocationDataController::class, 'store']);

// Show Location Data for a specific Cart
Route::get('carts/{cartId}/location-data', [LocationDataController::class, 'show']);

