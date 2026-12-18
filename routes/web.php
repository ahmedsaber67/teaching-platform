<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FreeClassController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public pages
|--------------------------------------------------------------------------
*/

Route::get('/', HomeController::class)->name('home');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/courses/{course}/lessons/{lesson}', [LessonController::class, 'show'])->name('lessons.show');

Route::get('/materials', [MaterialController::class, 'index'])->name('materials.index');

Route::get('/free-class', [FreeClassController::class, 'show'])->name('free-class.show');
Route::post('/free-class', [FreeClassController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('free-class.store');

Route::view('/about', 'about')->name('about');

Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('login.store');

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('register.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Student area and checkout
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/checkout/{plan}', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/{plan}', [CheckoutController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('checkout.store');
});

/*
|--------------------------------------------------------------------------
| Payment gateway endpoints
|--------------------------------------------------------------------------
*/

Route::post('/payments/callback', [PaymentController::class, 'callback'])->name('payments.callback');
Route::get('/payments/return', [PaymentController::class, 'return'])->name('payments.return');

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::resource('courses', Admin\CourseController::class)->except(['show']);

    Route::resource('courses.lessons', Admin\LessonController::class)->except(['show']);
    Route::resource('courses.plans', Admin\PlanController::class)->except(['show']);
    Route::resource('courses.materials', Admin\MaterialController::class)->except(['show']);

    Route::resource('coupons', Admin\CouponController::class)->except(['show']);

    Route::get('payments', [Admin\PaymentController::class, 'index'])->name('payments.index');
    Route::post('payments/{payment}/paid', [Admin\PaymentController::class, 'markPaid'])->name('payments.paid');

    Route::get('leads', [Admin\LeadController::class, 'index'])->name('leads.index');
    Route::patch('leads/{lead}', [Admin\LeadController::class, 'update'])->name('leads.update');
});
