<?php

use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\ProductController;
use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::get('/get-categories',   [CategoryController::class, 'getCategories']);
Route::get('/get-category/one', [CategoryController::class, 'getCategoryOne']);
Route::get('/get-category/two', [CategoryController::class, 'getCategoryTwo']);
Route::get('/get-category/three', [CategoryController::class, 'getCategoryThree']);
Route::get('/get-category/four', [CategoryController::class, 'getCategoryFour']);
Route::get('/get-category/five', [CategoryController::class, 'getCategoryFive']);
Route::get('/get-subcategories/{category_id}', [ProductController::class, 'getSubcategories']);

Route::get('/get-featured', [ProductController::class, 'getFeatured']);
Route::get('/get-products', [ProductController::class, 'getProducts']);