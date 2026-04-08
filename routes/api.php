<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::controller(ProductController::class)->group(function(){
     Route::get('/product/products','getProduct');
     Route::post('/product/add-product','addProduct');
     Route::post('/product/edit-product/{id}','editProduct');
     Route::delete('/product/delete-product/{id}','deleteProduct');
     Route::get('/product/search-product/name={name}','searchProdcut');
     Route::get('/product/category={cate}','searchCategory');
     Route::get('/product/detail={id}','getDetail');
     Route::get('/product/get-product/{id}','get_Product');
});
