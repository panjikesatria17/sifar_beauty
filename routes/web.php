<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\MembershipController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\RegistrationApprovalController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/programs', [PageController::class, 'programs'])->name('programs');
Route::get('/schedule', [PageController::class, 'schedule'])->name('schedule');
Route::get('/membership', [PageController::class, 'membership'])->name('membership');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/testimonials', [PageController::class, 'testimonials'])->name('testimonials');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/register', [RegistrationController::class, 'store'])->name('register');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::post('/logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('registrations', RegistrationApprovalController::class)->only(['index', 'destroy']);
    Route::post('registrations/{registration}/approve', [RegistrationApprovalController::class, 'approve'])->name('registrations.approve');
    Route::post('registrations/{registration}/reject', [RegistrationApprovalController::class, 'reject'])->name('registrations.reject');
    Route::get('registrations/cards/print', [RegistrationApprovalController::class, 'cards'])->name('registrations.cards');
    Route::resource('members', MemberController::class);
    Route::resource('enrollments', EnrollmentController::class);
    Route::post('enrollments/{enrollment}/add-schedule', [EnrollmentController::class, 'addSchedule'])->name('enrollments.addSchedule');
    Route::delete('member-schedules/{schedule}', [EnrollmentController::class, 'removeSchedule'])->name('enrollments.removeSchedule');
    Route::resource('programs', ProgramController::class);
    Route::resource('schedules', ScheduleController::class);
    Route::resource('memberships', MembershipController::class);
    Route::resource('gallery', GalleryController::class);
    Route::resource('testimonials', TestimonialController::class);
    Route::resource('contents', ContentController::class);
    Route::resource('payments', PaymentController::class)->only(['index', 'show']);
});
