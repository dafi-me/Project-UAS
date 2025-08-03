<?php

use App\Http\Controllers\GroceryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/signin', [GroceryController::class, 'signin']);
Route::post('/signin', [GroceryController::class, 'newSignin']);
Route::get('/signup', [GroceryController::class, 'signup']);
Route::post('/signup', [GroceryController::class, 'addPeople']);
Route::get('/home', [GroceryController::class, 'userHome']);
Route::get('/Detail/{id}', [GroceryController::class, 'viewDetail']);
Route::post('/order/{id}', [GroceryController::class, 'addOrder']);
Route::get('/order/{id}', [GroceryController::class, 'order']);
Route::post('/checkout',[GroceryController::class, 'checkout']);
Route::get('/delete/{id}', [GroceryController::class, 'delete']);
Route::get('/logout', [GroceryController::class, 'logout']);
Route::get('/profile/{id}', [GroceryController::class, 'profile']);
Route::put('/updateProfile/{id}', [GroceryController::class, 'updateProfile']);
Route::get('/accountMaintenance', [GroceryController::class, 'maintenance']);
Route::get('/deleteAccount/{id}', [GroceryController::class, 'deleteAccount']);
Route::put('/updateRole/{id}', [GroceryController::class, 'updateRole']);
Route::get('/updateAccount/{id}', [GroceryController::class, 'updateAccount']);

Route::get('/adminHome', [GroceryController::class, 'adminHome']);
Route::get('/DetailAdmin/{id}', [GroceryController::class, 'viewDetailAdmin']);
Route::post('/orderAdmin/{id}', [GroceryController::class, 'addOrderAdmin']);
Route::get('/orderAdmin/{id}', [GroceryController::class, 'orderAdmin']);
Route::post('/checkoutAdmin',[GroceryController::class, 'checkoutAdmin']);
Route::get('/deleteAdmin/{id}', [GroceryController::class, 'deleteAdmin']);
Route::get('/logoutAdmin', [GroceryController::class, 'logoutAdmin']);
Route::get('/profileAdmin/{id}', [GroceryController::class, 'profileAdmin']);
Route::put('/updateProfileAdmin/{id}', [GroceryController::class, 'updateProfileAdmin']);
