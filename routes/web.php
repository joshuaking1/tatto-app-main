<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ConsentFormController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\PortfolioImageController;
use App\Http\Controllers\PublicBookingController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\PayslipController;
use Illuminate\Support\Facades\Route;

// --- PUBLIC BOOKING PORTAL ROUTES ---
Route::get('/', [PublicBookingController::class, 'showServiceSelection'])->name('public.home');
Route::get('/our-artists', [PublicBookingController::class, 'showArtistList'])->name('public.artists');
Route::get('/artist/{artist}', [PublicBookingController::class, 'showArtistProfile'])->name('public.artist.profile');
Route::get('/book/{artist}', [PublicBookingController::class, 'showBookingForm'])->name('public.booking.form');
Route::post('/book/{artist}', [PublicBookingController::class, 'processBooking'])->name('public.booking.process');
Route::get('/book-online', [PublicBookingController::class, 'showOnlineBookingForm'])->name('public.booking.online');
Route::post('/book-online', [PublicBookingController::class, 'processOnlineBooking'])->name('public.booking.online.process');
Route::get('/booking/success', [PublicBookingController::class, 'showSuccessPage'])->name('public.booking.success');
Route::get('/api/artists/{artist}/availability', [PublicBookingController::class, 'getArtistAvailability'])->name('api.artist.availability');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/consent/success', function() {
    return view('consent.success');
})->name('consent.success');

// --- ADMIN & AUTH ROUTES ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('staff', StaffController::class);
    Route::patch('/staff/{staff}/toggle-status', [StaffController::class, 'toggleStatus'])->name('staff.toggle-status');
    Route::resource('artists', ArtistController::class); // Keep for backward compatibility
    Route::resource('services', ServiceController::class);
    Route::resource('products', ProductController::class);
    Route::resource('clients', ClientController::class);
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/calendar/bookings', [CalendarController::class, 'getBookings'])->name('calendar.bookings');
    Route::resource('bookings', BookingController::class)->except([
        'create', 'index'
    ]);
    
    // Consent Form Routes
    Route::get('/bookings/{booking}/consent/create', [ConsentFormController::class, 'create'])->name('consent.create');
    Route::post('/bookings/{booking}/consent', [ConsentFormController::class, 'store'])->name('consent.store');
    
    // Add a route to show a specific consent form
    Route::get('/consent/{consentForm}', [ConsentFormController::class, 'show'])->name('consent.show');
    
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
    
    // Route for the printable receipt
    Route::get('/sales/{sale}/receipt', [PosController::class, 'showReceipt'])->name('pos.receipt');
    
    // API endpoint for today's bookings search
    Route::get('/api/todays-bookings', [PosController::class, 'searchTodaysBookings'])
        ->middleware('auth')->name('api.bookings.search');
    
    // Payment Routes
    Route::post('/payments/paystack/initiate', [PaymentController::class, 'initiatePayment'])->name('paystack.initiate');
    Route::get('/payments/paystack/callback', [PaymentController::class, 'handleCallback'])->name('paystack.callback');
    Route::get('/payments/success', function() {
        return view('payments.success');
    })->name('payments.success');
    
    // Queue Routes
    Route::get('/queue', [QueueController::class, 'index'])->name('queue.index');
    Route::post('/queue', [QueueController::class, 'store'])->name('queue.store');
    Route::patch('/queue/{walkInQueue}/serve', [QueueController::class, 'serve'])->name('queue.serve');
    Route::patch('/queue/{walkInQueue}/complete', [QueueController::class, 'complete'])->name('queue.complete');
    
    // Portfolio Routes
    Route::post('/artists/{artist}/portfolio', [PortfolioImageController::class, 'store'])->name('portfolio.store');
    Route::delete('/portfolio/{image}', [PortfolioImageController::class, 'destroy'])->name('portfolio.destroy');
    
    // Analytics Routes
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('/analytics/transactions', [AnalyticsController::class, 'transactionAnalysis'])->name('analytics.transactions');
    Route::get('/analytics/export', [AnalyticsController::class, 'export'])->name('analytics.export');

    // Payslip Routes
    Route::resource('payslips', PayslipController::class)->only(['index','create','store','show']);
});

// The webhook must be OUTSIDE the auth middleware group, as Paystack's servers will call it
Route::post('/payments/paystack/webhook', [PaymentController::class, 'handleWebhook'])->name('paystack.webhook');

// Public queue display route (no authentication required)
Route::get('/queue/display', [QueueController::class, 'display'])->name('queue.display');

// API endpoint for queue data (no authentication required)
Route::get('/api/queue', [QueueController::class, 'getQueueData'])->name('queue.data');

require __DIR__.'/auth.php';
