<?php

use Illuminate\Http\Request;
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

Route::get('/restaurants', 'RestaurantController@index');
Route::get('/restaurants/{categoryIndex}', 'RestaurantController@restaurantByCategory');
Route::get('/categories','CategoryController@index');

Route::post('/orders', 'OrderController@store')->middleware('throttle:20,1');
Route::post('/orders/make/payment', 'OrderController@makePayment')->middleware('throttle:20,1');
