<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CoachController;
use App\Http\Controllers\ContactSubmissionController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\FinancialEntryController;
use App\Http\Controllers\PublicChatbotController;
use App\Http\Controllers\SavingsGoalController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\WorkspaceController;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Route;

Route::view('/', 'marketing.home')->name('home');
Route::view('/about', 'marketing.about')->name('about');
Route::view('/product', 'marketing.product')->name('product');
Route::view('/privacy', 'legal.privacy')->name('privacy');
Route::view('/terms', 'legal.terms')->name('terms');
Route::get('/contact', [ContactSubmissionController::class, 'show'])->name('contact');
Route::post('/contact', [ContactSubmissionController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
Route::post('/chatbot/messages', [PublicChatbotController::class, 'store'])
    ->middleware('throttle:12,1')
    ->name('chatbot.messages.store');
Route::post('/stripe/webhook', StripeWebhookController::class)
    ->middleware('throttle:120,1')
    ->withoutMiddleware([ValidateCsrfToken::class])
    ->name('stripe.webhook');
Route::get('/checkout/confirmation/{subscriptionId}', [CheckoutController::class, 'confirmation'])
    ->whereNumber('subscriptionId')
    ->middleware('auth')
    ->name('checkout.confirmation');
Route::get('/checkout/{subscriptionId}/cancel', [CheckoutController::class, 'cancel'])
    ->whereNumber('subscriptionId')
    ->middleware('auth')
    ->name('checkout.cancel');
Route::post('/checkout/{plan}/{interval}', [CheckoutController::class, 'store'])
    ->whereIn('plan', ['plus', 'family'])
    ->whereIn('interval', ['month', 'year'])
    ->middleware(['auth', 'throttle:5,1'])
    ->name('checkout.store');

Route::middleware('guest')->group(function (): void {
    Route::get('/auth/google/redirect', [AuthController::class, 'redirectToGoogle'])->name('auth.google.redirect');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegistration'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [WorkspaceController::class, 'index'])->name('dashboard');
    Route::get('/records', [WorkspaceController::class, 'records'])->name('records.index');
    Route::get('/activity', [WorkspaceController::class, 'activity'])->name('activity.index');
    Route::get('/budgets', [WorkspaceController::class, 'budgets'])->name('budgets.index');
    Route::get('/goals', [WorkspaceController::class, 'goals'])->name('goals.index');
    Route::get('/insights', [WorkspaceController::class, 'insights'])->name('insights.index');
    Route::post('/entries', [FinancialEntryController::class, 'store'])->name('entries.store');
    Route::delete('/entries/{entryId}', [FinancialEntryController::class, 'destroy'])->whereNumber('entryId')->name('entries.destroy');
    Route::post('/budgets', [BudgetController::class, 'store'])->name('budgets.store');
    Route::post('/goals', [SavingsGoalController::class, 'store'])->name('goals.store');
    Route::post('/goals/{goalId}/contributions', [SavingsGoalController::class, 'contribute'])->whereNumber('goalId')->name('goals.contribute');
    Route::delete('/goals/{goalId}', [SavingsGoalController::class, 'destroy'])->whereNumber('goalId')->name('goals.destroy');
    Route::get('/coach', [CoachController::class, 'index'])->name('coach.index');
    Route::post('/coach/messages', [CoachController::class, 'store'])->middleware('throttle:20,1')->name('coach.messages.store');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password.update');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/learn', [EducationController::class, 'index'])->name('learning.index');
    Route::get('/learn/{slug}', [EducationController::class, 'show'])->name('learning.show');
});

Route::middleware(['auth', 'can:manage-content'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::put('/users/{userId}/role', [AdminController::class, 'updateRole'])->whereNumber('userId')->name('users.role.update');
    Route::get('/lessons', [EducationController::class, 'adminIndex'])->name('lessons.index');
    Route::get('/lessons/create', [EducationController::class, 'create'])->name('lessons.create');
    Route::post('/lessons', [EducationController::class, 'store'])->name('lessons.store');
    Route::get('/lessons/{lesson}/edit', [EducationController::class, 'edit'])->name('lessons.edit');
    Route::put('/lessons/{lesson}', [EducationController::class, 'update'])->name('lessons.update');
    Route::delete('/lessons/{lesson}', [EducationController::class, 'destroy'])->name('lessons.destroy');
});
