<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\UptController;
use App\Http\Controllers\Admin\UltgController;
use App\Http\Controllers\Admin\BidangController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\RouteController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->name('admin.')->group(function () {
    // Auth
    Route::get('login', [AuthController::class, 'login'])->name('login');
    Route::post('login', [AuthController::class, 'authenticate'])->name('authenticate');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Password Reset Routes
    Route::get('forgot-password', [AuthController::class, 'forgotPasswordForm'])->name('password.request');
    Route::post('forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('reset-password/{token}', [AuthController::class, 'resetPasswordForm'])->name('password.reset');
    Route::post('reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

    // Profile
    Route::get('profile', [AuthController::class, 'profile'])->name('profile');
    Route::get('profile/edit', [AuthController::class, 'editProfile'])->name('profile.edit');
    Route::put('profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::get('profile/change-password', [AuthController::class, 'changePasswordForm'])->name('profile.change-password');
    Route::put('profile/change-password', [AuthController::class, 'updatePassword'])->name('profile.update-password');

    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Users
    Route::get('users/export', [UserController::class, 'export'])->name('users.export');
    Route::post('users/import', [UserController::class, 'import'])->name('users.import');
    Route::resource('users', UserController::class);
    Route::post('users/bulk-operations', [UserController::class, 'bulkOperations'])->name('users.bulk-operations');
    Route::get('users/{user}/assign-roles', [UserController::class, 'assignRoles'])->name('users.assign-roles');
    Route::put('users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');
    Route::put('users/{user}/deactivate', [UserController::class, 'deactivate'])->name('users.deactivate');

    // Roles
    Route::get('roles/export', [RoleController::class, 'export'])->name('roles.export');
    Route::post('roles/import', [RoleController::class, 'import'])->name('roles.import');
    Route::resource('roles', RoleController::class);
    Route::get('roles/{role}/clone', [RoleController::class, 'clone'])->name('roles.clone');
    Route::get('roles/{role}/assign-permissions', [RoleController::class, 'assignPermissions'])->name('roles.assign-permissions');

    // Permissions
    Route::get('permissions/export', [PermissionController::class, 'export'])->name('permissions.export');
    Route::post('permissions/import', [PermissionController::class, 'import'])->name('permissions.import');
    Route::resource('permissions', PermissionController::class);
    Route::post('permissions/bulk-operations', [PermissionController::class, 'bulkOperations'])->name('permissions.bulk-operations');

    // UPT
    Route::get('upt/export', [UptController::class, 'export'])->name('upt.export');
    Route::post('upt/import', [UptController::class, 'import'])->name('upt.import');
    Route::resource('upt', UptController::class);
    Route::put('upt/{upt}/activate', [UptController::class, 'activate'])->name('upt.activate');
    Route::put('upt/{upt}/deactivate', [UptController::class, 'deactivate'])->name('upt.deactivate');

    // ULTG
    Route::get('ultg/export', [UltgController::class, 'export'])->name('ultg.export');
    Route::post('ultg/import', [UltgController::class, 'import'])->name('ultg.import');
    Route::resource('ultg', UltgController::class);
    Route::post('ultg/bulk-operations', [UltgController::class, 'bulkOperations'])->name('ultg.bulk-operations');

    // Bidangs
    Route::get('bidangs/export', [BidangController::class, 'export'])->name('bidangs.export');
    Route::post('bidangs/import', [BidangController::class, 'import'])->name('bidangs.import');
    Route::resource('bidangs', BidangController::class);

    // Employees
    Route::get('employees/export', [EmployeeController::class, 'export'])->name('employees.export');
    Route::post('employees/import', [EmployeeController::class, 'import'])->name('employees.import');
    Route::resource('employees', EmployeeController::class);

    // Routes
    Route::resource('routes', RouteController::class)->only(['index', 'edit', 'update']);
    Route::get('routes/sync', [RouteController::class, 'sync'])->name('routes.sync');
});