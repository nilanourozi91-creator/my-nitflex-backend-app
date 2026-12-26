<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController as ApiPaymentController;
use App\Http\Controllers\Api\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Api\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Api\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\pro;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\WishlistController;
use App\Http\Controllers\PouplerProdects;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserController;
use App\Models\Cart;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/cartdata', [CartController::class, 'store']);
});
// Route::post('/logout', [AuthController::class, 'logout']);
    Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('cartuser',CartController::class);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::post('/cart', [CartController::class, 'addToCart']);
    Route::post('/payments', [ApiPaymentController::class, 'store']);
    });
    Route::post( '/wishlist', [WishlistController::class, 'store'] );
Route::get('/payments', [ApiPaymentController::class, 'index']);
Route::get( '/wishlist', [WishlistController::class, 'index'] );
Route::get('/prodata',[ProductController::class,'GetData']);
Route::get('/GetDataSingle',[ProductController::class,'GetDataSingle']);
Route::get('/prodata',[ProductController::class,'GetData']);
Route::apiResource('/products',ProductController::class);
Route::apiResource('/reviews',ReviewController::class);
Route::apiResource('/catagory',CategoryController::class);
route::post('/setorder',[OrderController::class,'store']);
route::get('/order',[OrderController::class,'index']);
route::apiResource('/cart',CartController::class);
Route::get('/get-getlatestprodect',[ProductController::class,'getlatestprodect']);
Route::get('/get-getcurrentproduct',[ProductController::class,'CurrentProdect']);
Route::get('/get-getlatestorder',[ProductController::class,'getlatestOrders']);
Route::get('/get-getlatestprodect',[ProductController::class,'getlatestprodect']);
Route::get('/get-getlatestprodect',[ProductController::class,'getlatestprodect']);
// dashbored all get data
Route::get('/GetCountOrder',[OrderController::class,'GetCountOrder']);
Route::get('/GetCountProdects',[ProductController ::class,'GetCountProdects']);
Route::apiResource('/GetAllprodects',pro::class);
Route::get('/GetAllCustomers',[UserController::class,'GetAllCustomers']);
Route::apiResource('alluser',UserController::class);
Route::apiResource('/catagories',CategoryController::class);
route::get('/GetProdectByCategory',[ProductController::class ,'GetProdectByCategory']);