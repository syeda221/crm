<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AutomationController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\IntegrationController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PipelineController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('leads', LeadController::class);
    Route::post('leads/{lead}/notes', [LeadController::class, 'addNote'])->name('leads.notes.store');
    Route::post('leads/{lead}/activities', [LeadController::class, 'logActivity'])->name('leads.activities.store');
    Route::post('leads/{lead}/convert', [LeadController::class, 'convertToCustomer'])->name('leads.convert');

    Route::get('pipeline', [PipelineController::class, 'index'])->name('pipeline.index');
    Route::patch('pipeline/{lead}/move', [PipelineController::class, 'moveStage'])->name('pipeline.move');

    Route::resource('customers', CustomerController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('customers/{customer}/contacts', [CustomerController::class, 'addContact'])->name('customers.contacts.store');

    Route::resource('follow-ups', FollowUpController::class)->only(['index', 'create', 'store']);
    Route::post('follow-ups/{followUp}/complete', [FollowUpController::class, 'complete'])->name('follow-ups.complete');
    Route::post('follow-ups/{followUp}/snooze', [FollowUpController::class, 'snooze'])->name('follow-ups.snooze');
    Route::post('follow-ups/{followUp}/reschedule', [FollowUpController::class, 'reschedule'])->name('follow-ups.reschedule');

    Route::get('calendar', [CalendarController::class, 'index'])->name('calendar.index');

    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('notifications/unread-check', [NotificationController::class, 'unreadCheck'])->name('notifications.unread-check');
    Route::post('notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('notifications/fcm-token', [NotificationController::class, 'saveFcmToken'])->name('notifications.fcm-token');
    Route::post('notifications/preferences', [NotificationController::class, 'updatePreferences'])->name('notifications.preferences');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.export-csv');

    Route::middleware('admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show', 'destroy']);
        Route::patch('users/{user}/toggle', [UserController::class, 'toggleActive'])->name('users.toggle');

        Route::get('automations', [AutomationController::class, 'index'])->name('automations.index');
        Route::put('automations/{rule}', [AutomationController::class, 'update'])->name('automations.update');

        Route::get('integrations', [IntegrationController::class, 'index'])->name('integrations.index');
        Route::post('integrations', [IntegrationController::class, 'update'])->name('integrations.update');
        Route::post('integrations/regenerate-token', [IntegrationController::class, 'regenerateToken'])->name('integrations.regenerate-token');
        Route::post('integrations/sync-now', [IntegrationController::class, 'syncNow'])->name('integrations.sync-now');

        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings/general', [SettingController::class, 'updateGeneral'])->name('settings.general');
        Route::post('settings/sources', [SettingController::class, 'storeSource'])->name('settings.sources.store');
        Route::post('settings/services', [SettingController::class, 'storeService'])->name('settings.services.store');
        Route::post('settings/statuses', [SettingController::class, 'storeStatus'])->name('settings.statuses.store');
    });
});
