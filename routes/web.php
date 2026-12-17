<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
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

Route::match(['GET','POST'],'/signup',[UserController::class,'signUp'])->name('sign-up');
Route::match(['GET','POST'],'/login',[UserController::class,'login'])->name('login');
Route::get('/',[UserController::class,'index'])->name('index');
Route::get('/blog',[UserController::class,'vehicles'])->name('blog');
Route::get('/product-details',[UserController::class,'productDetails'])->name('pdp');

Route::middleware('authrole')->group(function(){
    Route::prefix('admin')->group(function(){
        Route::controller(AdminController::class)->group(function(){
            Route::get('/','dashboard')->name('admin');
            Route::post('/post-users','postUsers')->name('post-users');
            Route::get('/users','getUsers')->name('get-users');
            Route::match(['GET','POST'],'/update-users','updateUsers')->name('update-users');
            Route::get('/delete-users','deleteUsers')->name('delete-users');
            Route::post('/post-slider','postSlider')->name('post-slider');
            Route::get('/get-slider','getSlider')->name('get-slider');
            Route::get('/add-users','userForm')->name('add-users');
            Route::get('/add-slider','sliderForm')->name('add-slider');
            Route::get('/delete-slider','deleteSlider')->name('delete-slider');
            //Vehicles Route
            Route::get('/vehicles','getVehicles')->name('get-vehicles');
            Route::match(['GET','POST'],'/add-vehicles','addVehicles')->name('add-vehicles');
            Route::match(['GET','POST'],'/update-vehicles','updateVehicles')->name('update-vehicles');
            Route::get('/logout',[UserController::class,'logout'])->name('logout');
        });
    });
});

