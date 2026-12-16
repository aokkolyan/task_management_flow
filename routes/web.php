<?php

use App\Http\Controllers\AuditController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeadlineController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TaskAttachmentController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::redirect('/', '/dashboard');

    // 1. Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');

    // 2. Task assignment & management (authorization is enforced by TaskPolicy)
    Route::resource('tasks', TaskController::class);

    // 3. Progress tracking
    Route::get('/board', [TaskController::class, 'board'])->name('board');
    Route::patch('/tasks/{task}/progress', [ProgressController::class, 'update'])->name('tasks.progress');
    Route::post('/tasks/{task}/approve', [ProgressController::class, 'approve'])->name('tasks.approve');
    Route::post('/tasks/{task}/reject', [ProgressController::class, 'reject'])->name('tasks.reject');

    // 4. Collaboration
    Route::post('/tasks/{task}/comments', [CommentController::class, 'store'])->name('tasks.comments.store');
    Route::post('/tasks/{task}/attachments', [TaskAttachmentController::class, 'store'])->name('tasks.attachments.store');
    Route::get('/attachments/{attachment}', [TaskAttachmentController::class, 'download'])->name('attachments.download');
    Route::delete('/attachments/{attachment}', [TaskAttachmentController::class, 'destroy'])->name('attachments.destroy');

    // 5. Deadlines & notifications
    Route::get('/deadlines', [DeadlineController::class, 'index'])->name('deadlines.index');
    Route::get('/deadlines/events', [DeadlineController::class, 'events'])->name('deadlines.events');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');
    Route::get('/notifications/{id}', [NotificationController::class, 'open'])->name('notifications.open');

    Route::middleware('role:admin,manager')->group(function () {
        // 6. Reports
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/csv', [ReportController::class, 'csv'])->name('reports.csv');
        Route::get('/reports/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
        // "+ New person" on the task form
        Route::post('/users/quick', [UserController::class, 'quickStore'])->name('users.quick');
    });

    // 7. Users, roles & security (Admin only)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('departments', DepartmentController::class)->only(['store', 'destroy']);
        Route::get('/audit', [AuditController::class, 'index'])->name('audit');
        Route::get('/backup', [BackupController::class, 'download'])->name('backup');
    });
});
