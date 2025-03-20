<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CrudStandarController;
use App\Http\Controllers\CrudUploadController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PermisionController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\CheckAuth;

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
// Login
Route::get('/login', [AuthController::class, 'index'])->name('auth.index');
Route::post('/login/proses', [AuthController::class, 'proses'])->name('login.proses');
Route::get('/login-face', [AuthController::class, 'faceRecognition'])->name('auth.face');
Route::post('/face/proses', [AuthController::class, 'faceProsses'])->name('face.proses');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard
Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::get('/home', [HomeController::class, 'index'])->name('home.index');

Route::middleware([CheckAuth::class])->group(function(){

    // Crud Standar
    Route::get('/crud_standar', [CrudStandarController::class, 'index'])->name('crud_standar.index');
    Route::get('/crud_standar/add', [CrudStandarController::class, 'add'])->name('crud_standar.add');
    Route::post('/crud_standar/store', [CrudStandarController::class, 'store'])->name('crud_standar.store');
    Route::get('/crud_standar/edit/{id}', [CrudStandarController::class, 'edit']);
    Route::post('/crud_standar/update', [CrudStandarController::class, 'update'])->name('crud_standar.update');
    Route::get('/crud_standar/delete/{id}', [CrudStandarController::class, 'delete']);

    // Crud Upload
    Route::get('/crud_upload', [CrudUploadController::class, 'index'])->name('crud_upload.index');
    Route::get('/crud_upload/add', [CrudUploadController::class, 'add'])->name('crud_upload.add');
    Route::post('/crud_upload/store', [CrudUploadController::class, 'store'])->name('crud_upload.store');
    Route::get('/crud_upload/edit/{id}', [CrudUploadController::class, 'edit']);
    Route::post('/crud_upload/update', [CrudUploadController::class, 'update'])->name('crud_upload.update');
    Route::get('/crud_upload/delete/{id}', [CrudUploadController::class, 'delete']);

    // Crud Role
    Route::get('/permision', [PermisionController::class, 'index'])->name('permision.index');
    Route::get('/permision/add', [PermisionController::class, 'add'])->name('permision.add');
    Route::post('/permision/store', [PermisionController::class, 'store'])->name('permision.store');
    Route::get('/permision/edit/{id}', [PermisionController::class, 'edit']);
    Route::post('/permision/update', [PermisionController::class, 'update'])->name('permision.update');
    Route::get('/permision/delete/{id}', [PermisionController::class, 'delete']);

    // Crud User
    Route::get('/user', [UserController::class, 'index'])->name('user.index');
    Route::get('/user/add', [UserController::class, 'add'])->name('user.add');
    Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
    Route::get('/user/edit/{id}', [UserController::class, 'edit']);
    Route::post('/user/update', [UserController::class, 'update'])->name('user.update');
    Route::get('/user/delete/{id}', [UserController::class, 'delete']);
    Route::get('/user/activity', [UserController::class, 'activity']);
    Route::get('/user-face/{id}', [UserController::class, 'updateFace'])->name('user.face');
    Route::post('/user-descriptor', [UserController::class, 'faceProses'])->name('user.descriptor');

    //download exel
    Route::get('/export/api-logs-xlsx', [UserController::class, 'export'])->name('export.xlsx');


    // Menu
    Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
    Route::get('/menu/edit/{id}', [MenuController::class, 'edit']);
    Route::post('/menu/update', [MenuController::class, 'update'])->name('menu.update');




});
