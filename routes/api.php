<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\SellerController;
use App\Http\Controllers\Api\ProductController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::post('/admin/login', [AdminController::class, 'login']);
Route::post('/seller/login', [SellerController::class, 'login']);

use App\Http\Controllers\Api\SellerAuthController;

Route::post('/seller/login', [SellerAuthController::class, 'login']);

Route::middleware('auth:sanctum')->post(
    '/seller/products',
    [ProductController::class, 'addProduct']
);



Route::middleware('auth:sanctum')->group(function () {
    Route::post('/seller/products', [ProductController::class, 'addProduct']);
    Route::get('/seller/products', [ProductController::class, 'listProducts']);
    Route::delete('/seller/products/{id}', [ProductController::class, 'deleteProduct']);
});

// use App\Http\Controllers\AdminController;
// use App\Http\Controllers\SellerController;
// use App\Http\Controllers\ProductController;

// Route::post('/admin/login', [AdminAuthController::class, 'login']);

// Route::post('admin/login',[AdminController::class,'login']);
// Route::middleware('auth:sanctum')->group(function(){
//     Route::post('admin/seller/create',[AdminController::class,'createSeller']);
//     Route::get('admin/sellers',[AdminController::class,'listSellers']);
// });

// Route::post('seller/login',[SellerController::class,'login']);
// Route::middleware('auth:sanctum')->group(function(){
//     Route::post('seller/product/add',[ProductController::class,'addProduct']);
//     Route::get('seller/products',[ProductController::class,'listProducts']);
//     Route::delete('seller/product/{id}',[ProductController::class,'deleteProduct']);
//     Route::get('seller/product/{id}/pdf',[ProductController::class,'viewPdf']);
// });

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Api\Admin\AuthController as AdminAuthController;
// use App\Http\Controllers\Api\Seller\AuthController as SellerAuthController;
// use App\Http\Controllers\Api\Seller\ProductController;

// /*
// |--------------------------------------------------------------------------
// | API Routes
// |--------------------------------------------------------------------------
// */


// use App\Http\Controllers\Api\AdminController;

// Route::post('/admin/login', [AdminController::class, 'login']);




// // 🔓 Public Test Route
// Route::get('/test', function () {
//     return response()->json([
//         'status' => true,
//         'message' => 'API working fine'
//     ]);
// });

// /*
// |--------------------------------------------------------------------------
// | Admin Authentication Routes
// |--------------------------------------------------------------------------
// */
// Route::post('/admin/login', [AdminAuthController::class, 'login']);

// /*
// |--------------------------------------------------------------------------
// | Seller Authentication Routes
// |--------------------------------------------------------------------------
// */
// Route::post('/seller/login', [SellerAuthController::class, 'login']);

// /*
// |--------------------------------------------------------------------------
// | Protected Routes (Sanctum)
// |--------------------------------------------------------------------------
// */
// Route::middleware('auth:sanctum')->group(function () {

//     // 🔐 Logged-in user details
//     Route::get('/me', function (Request $request) {
//         return response()->json([
//             'id'    => $request->user()->id,
//             'name'  => $request->user()->name,
//             'email' => $request->user()->email,
//             'role'  => $request->user()->role,
//         ]);
//     });

//     /*
//     |--------------------------------------------------------------------------
//     | Admin Routes
//     |--------------------------------------------------------------------------
//     */
//     Route::middleware('role:admin')->group(function () {

//         Route::post('/admin/sellers', [AdminAuthController::class, 'createSeller']);
//         Route::get('/admin/sellers', [AdminAuthController::class, 'listSellers']);

//     });

//     /*
//     |--------------------------------------------------------------------------
//     | Seller Routes
//     |--------------------------------------------------------------------------
//     */
//     Route::middleware('role:seller')->group(function () {

//         Route::post('/seller/products', [ProductController::class, 'store']);
//         Route::get('/seller/products', [ProductController::class, 'index']);
//         Route::delete('/seller/products/{id}', [ProductController::class, 'destroy']);

//     });

//     /*
//     |--------------------------------------------------------------------------
//     | Logout (Common)
//     |--------------------------------------------------------------------------
//     */
//     Route::post('/logout', function (Request $request) {
//         $request->user()->currentAccessToken()->delete();

//         return response()->json([
//             'status' => true,
//             'message' => 'Logged out successfully'
//         ]);
//     });
// });
