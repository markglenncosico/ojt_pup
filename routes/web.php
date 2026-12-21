<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,AccountController,ProfileController,SettingsController,CompanyController,DashboardController,AttendanceController,ReportController,NotificationController};
use App\Http\Middleware\RoleMiddleware as R;

Route::redirect('/', '/login');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class,'showLogin'])->name('login');
    Route::post('/login', [AuthController::class,'login']);
    Route::get('/register', [AuthController::class,'showRegister']);
    Route::post('/register', [AuthController::class,'register']);
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class,'logout']);
    Route::post('/notifications/read', [NotificationController::class,'read']);
    Route::post('/notifications/read-all', [NotificationController::class,'readAll']);
    Route::get('/profile', [ProfileController::class,'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class,'update']);
    Route::get('/settings', [SettingsController::class,'edit'])->name('settings.edit');
    Route::put('/settings', [SettingsController::class,'update']);
    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard'); // role-based screen
    Route::middleware(R::class.':student')->group(function () {
        Route::post('/attendance', [AttendanceController::class,'store']);          // clock in
        Route::put('/attendance/{log}/out', [AttendanceController::class,'clockOut']); // clock out
        Route::delete('/attendance/{log}', [AttendanceController::class,'destroy']);
        Route::post('/reports', [ReportController::class,'store']);
    });
    Route::middleware(R::class.':superadmin')->group(function () {
        Route::post('/accounts', [AccountController::class,'store']);   // superadmin creates coordinator / supervisor accounts
    });
    Route::middleware(R::class.':coordinator')->group(function () {
        Route::resource('companies', CompanyController::class)->only(['store','update','destroy']);
    });
    Route::middleware(R::class.':supervisor')->group(function () {
        Route::put('/attendance/{log}', [AttendanceController::class,'review']);
        Route::put('/reports/{report}', [ReportController::class,'review']);
    });
});
