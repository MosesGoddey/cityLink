<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\PassengerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GuestController::class, 'home'])->name('home');
Route::get('/about', [GuestController::class, 'about'])->name('about');
Route::get('/services', [GuestController::class, 'services'])->name('services');
Route::get('/contact', [GuestController::class, 'contact'])->name('contact');
Route::post('/contact', [GuestController::class, 'supportReceived'])->name('contact.submit');
Route::get('/manage-booking', [GuestController::class, 'manageBooking'])->name('manage-booking');
Route::get('/feedback', [GuestController::class, 'feedback'])->name('feedback');
Route::post('/feedback', [GuestController::class, 'feedbackReceived'])->name('feedback.submit');
Route::get('/courier-feedback', [GuestController::class, 'courierFeedback'])->name('courier-feedback');
Route::post('/courier-feedback', [GuestController::class, 'feedbackReceived'])->name('courier-feedback.submit');
Route::get('/terms', [GuestController::class, 'terms'])->name('terms');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register.show');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:passenger'])->prefix('passenger')->name('passenger.')->group(function () {
    Route::get('/dashboard', [PassengerController::class, 'dashboard'])->name('dashboard');
    Route::post('/rides', [PassengerController::class, 'bookRide'])->name('rides.store');
    Route::post('/complaints', [PassengerController::class, 'storeComplaint'])->name('complaints.store');
});

Route::middleware(['auth', 'role:driver'])->prefix('driver')->name('driver.')->group(function () {
    Route::get('/dashboard', [DriverController::class, 'dashboard'])->name('dashboard');
    Route::patch('/availability', [DriverController::class, 'updateAvailability'])->name('availability.update');
    Route::patch('/rides/{ride}/status', [DriverController::class, 'updateRideStatus'])->name('rides.status');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/drivers', [AdminController::class, 'storeDriver'])->name('drivers.store');
    Route::post('/vehicles', [AdminController::class, 'storeVehicle'])->name('vehicles.store');
    Route::post('/maintenance', [AdminController::class, 'storeMaintenance'])->name('maintenance.store');
    Route::post('/payments', [AdminController::class, 'storePayment'])->name('payments.store');
    Route::patch('/complaints/{complaint}', [AdminController::class, 'updateComplaint'])->name('complaints.update');
});
