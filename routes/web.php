<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::get('/hello',  function (){
    return view('hello');
});


Route::get("user", [UserController::class, 'getUser']);

Route::get("okuser/{val}", [UserController::class, 'okUser']);

Route::get("getusername/{name}", [UserController::class, 'getUserName']);

Route::get("login", [UserController::class, 'adminLogin']);


Route::get("userArray", [UserController::class, 'userArrayPrint']);