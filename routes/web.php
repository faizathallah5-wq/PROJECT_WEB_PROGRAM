<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\GoogleAuthController;

/*
|--------------------------------------------------------------------------
| Public Routes (Guest & Authenticated)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalog', [ItemController::class, 'catalog'])->name('catalog');
Route::get('/item/{id}', [ItemController::class, 'show'])->name('item.show');
Route::get('/deals', [ItemController::class, 'deals'])->name('deals');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Google Route
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| Authenticated User Routes (Customer/Tenant)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');

    // Bookings
    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('my.bookings');
    Route::post('/booking/create', [BookingController::class, 'create'])->name('booking.create');
    Route::get('/booking/{id}', [BookingController::class, 'show'])->name('booking.show');
    Route::get('/booking/{id}/pay', [BookingController::class, 'pay'])->name('booking.pay');
    Route::post('/booking/{id}/return', [BookingController::class, 'returnItem'])->name('booking.return');
    Route::get('/booking/{id}/check-payment', [BookingController::class, 'checkPaymentStatus'])->name('booking.check.payment');
});


Route::post('/midtrans/notification', [PaymentController::class, 'notification'])
    ->name('midtrans.notification')
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/items', [AdminController::class, 'items'])->name('items');
    Route::post('/items', [AdminController::class, 'storeItem'])->name('items.store');
    Route::put('/items/{id}', [AdminController::class, 'updateItem'])->name('items.update');
    Route::delete('/items/{id}', [AdminController::class, 'deleteItem'])->name('items.delete');
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{id}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{id}', [AdminController::class, 'deleteCategory'])->name('categories.delete');
    Route::get('/categories-json', [AdminController::class, 'getCategoriesJson'])->name('categories.json');
    Route::post('/categories-json', [AdminController::class, 'storeCategoryJson'])->name('categories.store.json');
    Route::put('/categories-json/{id}', [AdminController::class, 'updateCategoryJson'])->name('categories.update.json');
    Route::delete('/categories-json/{id}', [AdminController::class, 'deleteCategoryJson'])->name('categories.delete.json');
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
    Route::put('/bookings/{id}', [AdminController::class, 'updateBooking'])->name('bookings.update');
    Route::get('/payments', [AdminController::class, 'payments'])->name('payments');
    Route::put('/payments/{id}', [AdminController::class, 'updatePayment'])->name('payments.update');
    Route::get('/returns', [AdminController::class, 'returns'])->name('returns');
    Route::put('/returns/{id}', [AdminController::class, 'updateReturn'])->name('returns.update');

        // ========================================
    // KTP Verification Management
    // ========================================
    Route::get('/ktp-verification', [AdminController::class, 'ktpVerification'])->name('ktp-verification');
    Route::post('/ktp-verification/{id}/approve', [AdminController::class, 'approveKtp'])->name('ktp-verification.approve');
    Route::post('/ktp-verification/{id}/reject', [AdminController::class, 'rejectKtp'])->name('ktp-verification.reject');
});