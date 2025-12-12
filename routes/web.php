<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', function () {
    return view('login');
});
Route::get('register', function () {
    return view('register');
});
route::post('register',[RegisterController::class,'register']);
route::post('login',[LoginController::class,'login']);
route::get('logout',[LoginController::class,'logout']);
route::get('home',[HomeController::class,'index']);

route::prefix('website/')->group(function(){
    route::get('list',[WebsiteController::class,'index']);
    route::get('create',[WebsiteController::class,'create']);
    route::post('store',[WebsiteController::class,'store']);
    route::get('edit/{id}',[WebsiteController::class,'edit']);
    route::post('update/{id}',[WebsiteController::class,'update']);
    route::get('delete/{id}',[WebsiteController::class,'destroy']);
    route::get('show/{id}',[WebsiteController::class,'show']);
});

// Route::resource('project', WebsiteController::class);

