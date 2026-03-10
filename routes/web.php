<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\KomentarController;

Route::get('/', function () {
    return view('login');
});

Route::get('/register',[AuthController::class,'showRegister']);
Route::post('/register',[AuthController::class,'register']);

Route::get('/login',[AuthController::class,'showLogin']);
Route::post('/login',[AuthController::class,'login']);

Route::get('/logout',[AuthController::class,'logout']);

Route::get('/gallery',[DashboardController::class,'index'])->middleware('auth');

Route::get('/album',[AlbumController::class,'index'])->middleware('auth');
Route::get('/album/create',[AlbumController::class,'create'])->middleware('auth');
Route::post('/album/store',[AlbumController::class,'store'])->middleware('auth');
Route::get('/album/delete/{id}',[AlbumController::class,'delete'])->middleware('auth');

Route::get('/foto',[FotoController::class,'index'])->middleware('auth')->name('foto.upload');
Route::post('/foto/upload',[FotoController::class,'store'])->middleware('auth');

Route::post('/like/{id}',[LikeController::class,'like'])->middleware('auth');
Route::post('/komentar/{id}',[KomentarController::class,'store'])->middleware('auth');

Route::get('/admin', function () {

    if(!session('admin')){
        return redirect('/login');
    }

    return view('admin.dashboard');

});