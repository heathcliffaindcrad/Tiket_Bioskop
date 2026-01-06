<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\BookingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MovieController;
use App\Http\Controllers\Admin\StudioController;
use App\Http\Controllers\Admin\ShowtimeController;
use App\Http\Controllers\Admin\TicketController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// User Routes
Route::middleware(['auth', 'user'])->prefix('user')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/movie/{movie}', [HomeController::class, 'showMovie'])->name('user.movie.show');
    
    // Booking Routes
    Route::get('/booking/{showtime}', [BookingController::class, 'show'])->name('user.booking.show');
    Route::post('/booking/{showtime}', [BookingController::class, 'store'])->name('user.booking.store');
    Route::get('/checkout', [BookingController::class, 'checkout'])->name('user.tickets.checkout');
    Route::post('/confirm-payment', [BookingController::class, 'confirmPayment'])->name('user.confirm-payment');
    Route::delete('/ticket/{ticket}', [BookingController::class, 'cancel'])->name('user.ticket.cancel');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Movie Management
    Route::resource('movies', MovieController::class);
    
    // Studio Management
    Route::resource('studios', StudioController::class);
    
    // Showtime Management
    Route::resource('showtimes', ShowtimeController::class);
    
    // Ticket Management
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::put('/tickets/{ticket}/payment', [TicketController::class, 'updatePaymentStatus'])->name('tickets.updatePayment');
    Route::put('/tickets/{ticket}/status', [TicketController::class, 'updateTicketStatus'])->name('tickets.updateStatus');
    Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->name('tickets.destroy');
    Route::get('/tickets-report', [TicketController::class, 'report'])->name('tickets.report');

});
