<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AppController;

// Home / Splash
Route::get('/', function () {
    return view('index');
});

// Auth routes (SPA)
Route::get('/auth', function () {
    return view('index');
});
Route::get('/login', function () {
    return view('index');
});
Route::get('/register', function () {
    return view('index');
});

// Auth API routes
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// /app redirects to /app/dashboard (protected)
Route::get('/app', function () {
    return redirect()->route('app.dashboard');
})->middleware('auth');

// App Routes (protected)
Route::prefix('/app')->name('app.')->middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AppController::class, 'dashboard'])->name('dashboard');

    // Event Management
    Route::prefix('/events')->name('events.')->group(function () {
        Route::get('/all', [AppController::class, 'eventsAll'])->name('all');
        Route::get('/create', [AppController::class, 'eventsCreate'])->name('create');
        Route::get('/archived', [AppController::class, 'eventsArchived'])->name('archived');
        Route::get('/templates', [AppController::class, 'eventsTemplates'])->name('templates');
    });

    // Guest Management
    Route::prefix('/guests')->name('guests.')->group(function () {
        Route::get('/all', [AppController::class, 'guestsAll'])->name('all');
        Route::get('/import', [AppController::class, 'guestsImport'])->name('import');
        Route::get('/categories', [AppController::class, 'guestsCategories'])->name('categories');
        Route::get('/rsvp', [AppController::class, 'guestsRsvp'])->name('rsvp');
    });

    // SMS Invitations
    Route::prefix('/sms')->name('sms.')->group(function () {
        Route::get('/compose', [AppController::class, 'smsCompose'])->name('compose');
        Route::get('/templates', [AppController::class, 'smsTemplates'])->name('templates');
        Route::get('/tracking', [AppController::class, 'smsTracking'])->name('tracking');
        Route::get('/schedule', [AppController::class, 'smsSchedule'])->name('schedule');
    });

    // WhatsApp Cards
    Route::prefix('/whatsapp')->name('whatsapp.')->group(function () {
        Route::get('/generator', [AppController::class, 'whatsappGenerator'])->name('generator');
        Route::get('/templates', [AppController::class, 'whatsappTemplates'])->name('templates');
        Route::get('/distribution', [AppController::class, 'whatsappDistribution'])->name('distribution');
    });

    // RSVP Confirmation
    Route::get('/rsvp', [AppController::class, 'rsvp'])->name('rsvp');

    // Contribution Management
    Route::prefix('/contrib')->name('contrib.')->group(function () {
        Route::get('/classes', [AppController::class, 'contribClasses'])->name('classes');
        Route::get('/planning', [AppController::class, 'contribPlanning'])->name('planning');
        Route::get('/tracking', [AppController::class, 'contribTracking'])->name('tracking');
        Route::get('/installments', [AppController::class, 'contribInstallments'])->name('installments');
    });

    // Payment Gateway
    Route::prefix('/payments')->name('payments.')->group(function () {
        Route::get('/links', [AppController::class, 'paymentsLinks'])->name('links');
        Route::get('/methods', [AppController::class, 'paymentsMethods'])->name('methods');
        Route::get('/verification', [AppController::class, 'paymentsVerification'])->name('verification');
        Route::get('/receipts', [AppController::class, 'paymentsReceipts'])->name('receipts');
    });

    // Follow-Up Reminders
    Route::get('/followups', [AppController::class, 'followups'])->name('followups');

    // Calendar Sync
    Route::get('/calendar', [AppController::class, 'calendar'])->name('calendar');

    // Reports & Analytics
    Route::prefix('/reports')->name('reports.')->group(function () {
        Route::get('/financial', [AppController::class, 'reportsFinancial'])->name('financial');
        Route::get('/attendance', [AppController::class, 'reportsAttendance'])->name('attendance');
        Route::get('/event', [AppController::class, 'reportsEvent'])->name('event');
    });

    // Notification Center
    Route::get('/notifications', [AppController::class, 'notifications'])->name('notifications');

    // User Management
    Route::prefix('/users')->name('users.')->group(function () {
        Route::get('/all', [AppController::class, 'usersAll'])->name('all');
        Route::get('/roles', [AppController::class, 'usersRoles'])->name('roles');
    });

    // Settings
    Route::get('/settings', [AppController::class, 'settings'])->name('settings');
});
