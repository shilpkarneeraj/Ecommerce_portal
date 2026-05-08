<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EcommerceController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\subcategoryController;
use App\Http\Controllers\ProductdetailController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VendorController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [EcommerceController::class,'index']);

Route::get('/category/{slug}', [CategoryController::class,'detail']);

Route::get('/category/electronics/{slug}', [SubcategoryController::class,'detail']);

Route::get('/category/electronics/tv/{slug}', [ProductdetailController::class,'detail']);

Route::get('/cart-list/{slug}',[CartController::class,'list']);

Route::get('/checkout/{slug}',[CheckoutController::class,'checkout']);

Route::get('register',[UserController::class,'register']);

Route::get('register1',[UserController::class,'register1']);

Route::get('login',[UserController::class,'login']);

Route::get('login1',[UserController::class,'login1']);

// user dashboard routes start here:
Route::get('user',[UserController::class,'index']);

Route::get('order-history/',[UserController::class,'history']);

Route::get('view-detail/',[UserController::class,'detail']);

Route::get('settings/',[UserController::class,'settings']);


// vendor dashboard start here:
Route::get('vendor/signup',[VendorController::class,'signup']);

Route::get('vendor/login',[VendorController::class,'login']);

Route::get('vendor/forget',[VendorController::class,'forget']);

Route::get('vendor/',[VendorController::class,'index']);