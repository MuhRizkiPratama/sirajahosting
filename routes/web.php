<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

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
// Route::get('/welcome', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('index');})->name('index');


// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Routes
Route::middleware('auth:admin')->group(function () {
    Route::get('/dashboard-admin', function () {
        return view('dashboard_admin');})->name('dashboard.admin');
});

Route::middleware('auth:user')->group(function () {
    Route::get('/dashboard-user', function () {
        return view('dashboard_user');})->name('dashboard.user');
});