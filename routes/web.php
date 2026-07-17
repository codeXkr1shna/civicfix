<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\BackendAuthController;
use App\Http\Controllers\BackendSettingsController;

Route::view('/about', 'frontend.about')->name('about');
Route::view('/contact', 'frontend.contact')->name('contact');
Route::get('/news', [App\Http\Controllers\NewsController::class, 'index'])->name('news');
Route::get('/news/{slug}', [App\Http\Controllers\NewsController::class, 'show'])->name('news.show');

Route::get('/', function () {
    return view('frontend.master');
})->name('home');

Route::get('/test', function () {
    echo "hello world!";
});

Route::view('/employee/create', 'employee.create')->name('employee.create');
Route::post('/employee/store', [EmployeeController::class, 'store'])->name('employee.store');

// Auth routes
Route::view('/register', 'backend.auth.register')->name('register');
Route::post('/register', [BackendAuthController::class, 'register'])->name('register.submit');
Route::view('/login', 'backend.auth.login')->name('login');
Route::post('/login', [BackendAuthController::class, 'login'])->name('login.submit');
Route::get('/logout', [BackendAuthController::class, 'logout'])->name('logout');

// Password reset
Route::get('/password/reset', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/email', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');

// Citizen dashboard
Route::view('/dashboard', 'frontend.dashboard')->name('dashboard')->middleware('auth');

// Admin routes (auth + admin role required)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::view('/admin', 'backend.dashboard')->name('admin.dashboard');
    Route::get('/complains', [App\Http\Controllers\AdminComplaintController::class, 'index'])->name('complains');
    Route::view('/admin/settings', 'backend.settings')->name('admin.settings');
    Route::post('/admin/settings/store', [BackendSettingsController::class, 'store'])->name('admin.settings.store');

    // Admin news
    Route::get('/admin/news', [App\Http\Controllers\AdminNewsController::class, 'index'])->name('admin.news.index');
    Route::get('/admin/news/create', [App\Http\Controllers\AdminNewsController::class, 'create'])->name('admin.news.create');
    Route::post('/admin/news/store', [App\Http\Controllers\AdminNewsController::class, 'store'])->name('admin.news.store');
    Route::get('/admin/news/edit/{id}', [App\Http\Controllers\AdminNewsController::class, 'edit'])->name('admin.news.edit');
    Route::post('/admin/news/update/{id}', [App\Http\Controllers\AdminNewsController::class, 'update'])->name('admin.news.update');
    Route::post('/admin/news/delete/{id}', [App\Http\Controllers\AdminNewsController::class, 'destroy'])->name('admin.news.destroy');

    // Admin user management
    Route::get('/admin/users', [App\Http\Controllers\AdminUserController::class, 'index'])->name('admin.users.index');
    Route::post('/admin/users/{user}/toggle-active', [App\Http\Controllers\AdminUserController::class, 'toggleActive'])->name('admin.users.toggle-active');
    Route::post('/admin/users/{user}/toggle-verified', [App\Http\Controllers\AdminUserController::class, 'toggleVerified'])->name('admin.users.toggle-verified');

    // Admin analytics
    Route::get('/admin/analytics', [App\Http\Controllers\AdminUserController::class, 'analytics'])->name('admin.analytics');

    // Admin resolved complaints
    Route::get('/admin/resolved', [App\Http\Controllers\Admin\AdminResolvedController::class, 'index'])->name('admin.resolved.index');
    Route::get('/admin/resolved/create', [App\Http\Controllers\Admin\AdminResolvedController::class, 'create'])->name('admin.resolved.create');
    Route::post('/admin/resolved', [App\Http\Controllers\Admin\AdminResolvedController::class, 'store'])->name('admin.resolved.store');

    // Admin complaint management API (specific GET routes MUST come before {id} wildcard)
    Route::get('/admin/complaints/list', [App\Http\Controllers\AdminComplaintController::class, 'list'])->name('admin.complaints.list');
    Route::get('/admin/complaints/export', [App\Http\Controllers\AdminComplaintController::class, 'export'])->name('admin.complaints.export');
    Route::get('/admin/complaints/trends', [App\Http\Controllers\AdminComplaintController::class, 'trends'])->name('admin.complaints.trends');
    Route::get('/admin/complaints/{id}', [App\Http\Controllers\AdminComplaintController::class, 'show'])->name('admin.complaints.show');
    Route::post('/admin/complaints/{id}/update', [App\Http\Controllers\AdminComplaintController::class, 'update'])->name('admin.complaints.update');
    Route::post('/admin/complaints/{id}/notes', [App\Http\Controllers\AdminComplaintController::class, 'addNote'])->name('admin.complaints.notes');
    Route::post('/admin/complaints/merge', [App\Http\Controllers\AdminComplaintController::class, 'merge'])->name('admin.complaints.merge');
});

Route::get('/resolved', [App\Http\Controllers\ResolvedController::class, 'index'])->name('resolved');

Route::post('/api/chat', [App\Http\Controllers\ChatController::class, 'send'])->name('chat.send');

// Report routes
Route::middleware('auth')->group(function () {
    Route::post('/reports/store', [App\Http\Controllers\ReportController::class, 'store'])->name('reports.store');
    Route::get('/reports/my', [App\Http\Controllers\ReportController::class, 'myComplaints'])->name('reports.my');
    Route::get('/reports/all', [App\Http\Controllers\ReportController::class, 'overview'])->name('reports.all');
    Route::get('/reports/stats', [App\Http\Controllers\ReportController::class, 'stats'])->name('reports.stats');
    Route::get('/reports/{id}', [App\Http\Controllers\ReportController::class, 'show'])->name('reports.show');

    // User profile
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/upload-document', [App\Http\Controllers\ProfileController::class, 'uploadDocument'])->name('profile.upload-document');
    Route::post('/profile/update-name', [App\Http\Controllers\ProfileController::class, 'updateName'])->name('profile.update-name');
    Route::post('/profile/update-email', [App\Http\Controllers\ProfileController::class, 'updateEmail'])->name('profile.update-email');
    Route::post('/profile/change-password', [App\Http\Controllers\ProfileController::class, 'changePassword'])->name('profile.change-password');
    Route::post('/profile/logout', [App\Http\Controllers\ProfileController::class, 'logout'])->name('profile.logout');
});
