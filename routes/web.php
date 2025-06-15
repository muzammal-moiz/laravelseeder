<?php
use App\Http\Controllers\AuthController; 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PayPalController;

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

Route::get('/send-email', [EmailController::class, 'sendEmail']);


Route::get('payment', [PaymentController::class, 'index']);
Route::post('payment', [PaymentController::class, 'processPayment'])->name('payment.process');


Route::controller(AuthController::class)->group(function () {
    Route::get('login', 'login')->name('login');
    Route::post('authuser', 'authuser')->middleware('role:admin')->name('authuser');
});

//servicee
Route::get('users', [UserController::class, 'index'])->name('users.index');
Route::post('users', [UserController::class, 'store'])->name('users.store');
Route::put('users/{id}', [UserController::class, 'update'])->name('users.update');
Route::GET('users/{id}', [UserController::class, 'destroy'])->name('users.destroy');


//paypal
Route::get('paypal/create', [PayPalController::class, 'createPayment'])->name('paypal.create');
Route::get('paypal/success', [PayPalController::class, 'capturePayment'])->name('paypal.success');
Route::get('paypal/cancel', [PayPalController::class, 'cancelPayment'])->name('paypal.cancel');







