<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\StandardController;
use App\Http\Controllers\BalanceStandardController;
use App\Http\Controllers\CertificateTestDataController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\ReferenceStandardController;
use App\Http\Controllers\SpeedTimeTempLenght;
use App\Http\Controllers\PressureTimeLenght;
use App\Http\Controllers\OvenController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\UserGroupController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\TimeStandardController;
use App\Http\Controllers\SpeedStandardController;
use App\Http\Controllers\LengthStandardController;
use App\Http\Controllers\TemperatureStandardController;
use App\Http\Controllers\PressureStandardController;
use App\Http\Controllers\CaliperStandardController;
use App\Http\Controllers\CaliperCertificateController;
use App\Http\Controllers\LuxStandardController;
use App\Http\Controllers\LuxCertificateController;
use App\Http\Controllers\SoundStandardController;
use App\Http\Controllers\SoundCertificateController;
use App\Http\Controllers\TachometerStandardController;
use App\Http\Controllers\TachometerCertificateController;
use App\Http\Controllers\GlasswareStandardController;
use App\Http\Controllers\GlasswareCertificateController;
use App\Http\Controllers\VolumetricFlaskStandardController;
use App\Http\Controllers\VolumetricFlaskCertificateController;
use App\Http\Controllers\AngleStandardController;
use App\Http\Controllers\AngleCertificateController;
use App\Http\Controllers\DeadWeightStandardController;
use App\Http\Controllers\DeadWeightCertificateController;
use App\Http\Controllers\InvoiceController;

// ============================================================
// PUBLIC
// ============================================================
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $role = auth()->user()->role ?? 'user';
    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($role === 'agent') {
        return redirect()->route('agent.dashboard');
    }
    return redirect()->route('user.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ============================================================
// PROFILE (any authenticated user)
// ============================================================
Route::middleware('auth')->group(function () {
    Route::get('/profile/view', [ProfileController::class, 'ProfileView'])->name('profile.view');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.change.password');
});

// ============================================================
// AUTH ROUTES (login / register / password reset)
// ============================================================
require __DIR__.'/auth.php';

// ============================================================
// ADMIN CORE (role:admin only — never grantable)
// ============================================================
Route::middleware(['auth', 'role:admin'])->group(function () {

    // Admin Dashboard & Logout
    Route::get('/admin/dashboard', [AdminController::class, 'AdminDashboard'])->name('admin.dashboard');
    Route::post('/admin/logout', [AdminController::class, 'AdminLogout'])->name('admin.logout');

    // User Management (sensitive — admin only, not grantable)
    Route::resource('users', UserController::class);
    Route::patch('/users/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

    // ---- Permission Management ----
    Route::prefix('admin/permissions')->name('admin.permissions.')->group(function () {
        Route::get('/', [PermissionController::class, 'index'])->name('index');
        Route::get('/{user}', [PermissionController::class, 'userPermissions'])->name('user');
        Route::post('/{user}/grant', [PermissionController::class, 'grantToUser'])->name('grant-user');
        Route::post('/{user}/revoke', [PermissionController::class, 'revokeFromUser'])->name('revoke-user');
        Route::post('/{user}/sync', [PermissionController::class, 'syncUserPermissions'])->name('sync-user');
    });

    // ---- Group Management ----
    Route::prefix('admin/groups')->name('admin.groups.')->group(function () {
        Route::get('/', [UserGroupController::class, 'index'])->name('index');
        Route::get('/create', [UserGroupController::class, 'create'])->name('create');
        Route::post('/', [UserGroupController::class, 'store'])->name('store');
        Route::get('/{group}/edit', [UserGroupController::class, 'edit'])->name('edit');
        Route::put('/{group}', [UserGroupController::class, 'update'])->name('update');
        Route::delete('/{group}', [UserGroupController::class, 'destroy'])->name('destroy');
        Route::post('/{group}/sync-members', [UserGroupController::class, 'syncMembers'])->name('sync-members');
        Route::post('/{group}/grant', [PermissionController::class, 'grantToGroup'])->name('grant');
        Route::post('/{group}/revoke', [PermissionController::class, 'revokeFromGroup'])->name('revoke');
        Route::post('/{group}/sync', [PermissionController::class, 'syncGroupPermissions'])->name('sync');
    });

    // ---- Audit Logs ----
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
});

// ============================================================
// ORDERS — admin by default; Admin can grant to any agent/user
// ============================================================
Route::middleware(['auth', 'permission:orders'])->group(function () {
    Route::resource('orders', OrderController::class);
    Route::get('/orders/export/csv', [OrderController::class, 'exportCsv'])->name('orders.export.csv');
    Route::get('/orders/export/pdf', [OrderController::class, 'exportPdf'])->name('orders.export.pdf');
    Route::post('/orders/{id}/update-status', [OrderController::class, 'updateStatus'])->name('orders.update.status');
    Route::post('/orders/{id}/mark-paid', [OrderController::class, 'markAsPaid'])->name('orders.mark.paid');
    Route::post('/orders/{id}/mark-completed', [OrderController::class, 'markAsCompleted'])->name('orders.mark.completed');
    Route::post('/orders/{id}/mark-closed', [OrderController::class, 'markAsClosed'])->name('orders.mark.closed');
});

// ============================================================
// COMPANIES — admin by default; Admin can grant to any agent/user
// ============================================================
Route::middleware(['auth', 'permission:companies'])->group(function () {
    Route::resource('companies', CompanyController::class);
    Route::get('/companies/export/csv', [CompanyController::class, 'exportCsv'])->name('companies.export.csv');
    Route::get('/companies/export/pdf', [CompanyController::class, 'exportPdf'])->name('companies.export.pdf');
    Route::post('/companies/import/csv', [CompanyController::class, 'importCsv'])->name('companies.import.csv');
    Route::get('/companies/download/sample', [CompanyController::class, 'downloadSampleCsv'])->name('companies.download.sample');
    Route::patch('/companies/{id}/update-payment-status', [CompanyController::class, 'updatePaymentStatus'])->name('companies.update.payment.status');
    // AJAX orders list for company show page (pagination without full reload)
    Route::get('/companies/{id}/orders', [CompanyController::class, 'companyOrders'])->name('companies.orders');
});

// ============================================================
// TASKS — agents + admin by default; Admin can also grant to users
// ============================================================
Route::middleware(['auth', 'permission:tasks'])->group(function () {
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{id}', [TaskController::class, 'show'])->name('tasks.show');
    Route::get('/tasks/{id}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{id}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::post('/tasks/{id}/update-status', [TaskController::class, 'updateStatus'])->name('tasks.update.status');
    Route::post('/tasks/{id}/update-payment-status', [TaskController::class, 'updatePaymentStatus'])->name('tasks.update.payment-status');
    Route::post('/tasks/{id}/complete-payment', [TaskController::class, 'completePayment'])->name('tasks.complete-payment');
    Route::get('/tasks/export/csv', [TaskController::class, 'exportCsv'])->name('tasks.export.csv');
});

// ============================================================
// STANDARDS — agents + admin by default; Admin can grant to users
// ============================================================
Route::middleware(['auth', 'permission:standards'])->prefix('standards')->name('standards.')->group(function () {
    Route::get('/', [StandardController::class, 'index'])->name('index');

    // Balance Standard
    Route::prefix('balance')->name('balance.')->group(function () {
        Route::get('/', [BalanceStandardController::class, 'index'])->name('index');
        Route::post('/', [BalanceStandardController::class, 'store'])->name('store');
        Route::get('/{id}', [BalanceStandardController::class, 'show'])->name('show');
        Route::get('/{id}/sr-details', [BalanceStandardController::class, 'srDetails'])->name('sr-details');
        Route::get('/{id}/weight-details', [BalanceStandardController::class, 'getWeightDetails'])->name('weight-details');
        Route::get('/weight-details/{detailId}', [BalanceStandardController::class, 'getWeightDetail'])->name('weight-details.get');
        Route::put('/{id}', [BalanceStandardController::class, 'update'])->name('update');
        Route::delete('/{id}', [BalanceStandardController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle-status', [BalanceStandardController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/{id}/download-weight-sample-csv', [BalanceStandardController::class, 'downloadWeightSampleCsv'])->name('download-weight-sample-csv');
        Route::post('/{id}/import-weight-details', [BalanceStandardController::class, 'importWeightDetails'])->name('import-weight-details');
        Route::post('/{id}/weight-details', [BalanceStandardController::class, 'storeWeightDetail'])->name('weight-details.store');
        Route::put('/weight-details/{detailId}', [BalanceStandardController::class, 'updateWeightDetail'])->name('weight-details.update');
        Route::delete('/weight-details/{detailId}', [BalanceStandardController::class, 'destroyWeightDetail'])->name('weight-details.destroy');
        Route::get('/{id}/certificate-test-data', [CertificateTestDataController::class, 'index'])->name('certificate-test-data');
        Route::post('/{id}/save-test-data', [CertificateTestDataController::class, 'saveTestData'])->name('save-test-data');
        Route::get('/{id}/get-test-data', [CertificateTestDataController::class, 'getTestData'])->name('get-test-data');
        Route::get('/get-by-weight-set/{weightSetName}', [BalanceStandardController::class, 'getByWeightSet'])->name('get-by-weight-set');
    });

    // Dead Weight 200g Standard
    Route::prefix('dead-weight-200g')->name('dead-weight-200g.')->group(function () {
        Route::get('/', [DeadWeightStandardController::class, 'index'])->name('index');
        Route::post('/', [DeadWeightStandardController::class, 'store'])->name('store');
        Route::get('/{id}', [DeadWeightStandardController::class, 'show'])->name('show');
        Route::get('/{id}/sr-details', [DeadWeightStandardController::class, 'srDetails'])->name('sr-details');
        Route::get('/{id}/weight-details', [DeadWeightStandardController::class, 'getWeightDetails'])->name('weight-details');
        Route::get('/weight-details/{detailId}', [DeadWeightStandardController::class, 'getWeightDetail'])->name('weight-details.get');
        Route::put('/{id}', [DeadWeightStandardController::class, 'update'])->name('update');
        Route::delete('/{id}', [DeadWeightStandardController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle-status', [DeadWeightStandardController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/{id}/download-weight-sample-csv', [DeadWeightStandardController::class, 'downloadWeightSampleCsv'])->name('download-weight-sample-csv');
        Route::post('/{id}/import-weight-details', [DeadWeightStandardController::class, 'importWeightDetails'])->name('import-weight-details');
        Route::post('/{id}/weight-details', [DeadWeightStandardController::class, 'storeWeightDetail'])->name('weight-details.store');
        Route::put('/weight-details/{detailId}', [DeadWeightStandardController::class, 'updateWeightDetail'])->name('weight-details.update');
        Route::delete('/weight-details/{detailId}', [DeadWeightStandardController::class, 'destroyWeightDetail'])->name('weight-details.destroy');
        Route::get('/get-by-weight-set/{weightSetName}', [DeadWeightStandardController::class, 'getByWeightSet'])->name('get-by-weight-set');
    });

    // Alias for dead-weight
    Route::prefix('dead-weight')->name('dead-weight.')->group(function () {
        Route::get('/', [DeadWeightStandardController::class, 'index'])->name('index');
        Route::post('/', [DeadWeightStandardController::class, 'store'])->name('store');
        Route::get('/{id}', [DeadWeightStandardController::class, 'show'])->name('show');
        Route::get('/{id}/sr-details', [DeadWeightStandardController::class, 'srDetails'])->name('sr-details');
        Route::get('/{id}/weight-details', [DeadWeightStandardController::class, 'getWeightDetails'])->name('weight-details');
        Route::get('/weight-details/{detailId}', [DeadWeightStandardController::class, 'getWeightDetail'])->name('weight-details.get');
        Route::put('/{id}', [DeadWeightStandardController::class, 'update'])->name('update');
        Route::delete('/{id}', [DeadWeightStandardController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle-status', [DeadWeightStandardController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/{id}/download-weight-sample-csv', [DeadWeightStandardController::class, 'downloadWeightSampleCsv'])->name('download-weight-sample-csv');
        Route::post('/{id}/import-weight-details', [DeadWeightStandardController::class, 'importWeightDetails'])->name('import-weight-details');
        Route::post('/{id}/weight-details', [DeadWeightStandardController::class, 'storeWeightDetail'])->name('weight-details.store');
        Route::put('/weight-details/{detailId}', [DeadWeightStandardController::class, 'updateWeightDetail'])->name('weight-details.update');
        Route::delete('/weight-details/{detailId}', [DeadWeightStandardController::class, 'destroyWeightDetail'])->name('weight-details.destroy');
        Route::get('/get-by-weight-set/{weightSetName}', [DeadWeightStandardController::class, 'getByWeightSet'])->name('get-by-weight-set');
    });

    // Time Standard
    Route::prefix('time')->name('time.')->group(function () {
        Route::get('/', [TimeStandardController::class, 'index'])->name('index');
        Route::post('/', [TimeStandardController::class, 'store'])->name('store');
        Route::get('/{id}', [TimeStandardController::class, 'show'])->name('show');
        Route::put('/{id}', [TimeStandardController::class, 'update'])->name('update');
        Route::delete('/{id}', [TimeStandardController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle-status', [TimeStandardController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/{id}/test-data', [TimeStandardController::class, 'testData'])->name('test-data');
        Route::post('/{id}/save-test-data', [TimeStandardController::class, 'saveTestData'])->name('save-test-data');
        Route::post('/calculate-ajax', [TimeStandardController::class, 'calculateAjax'])->name('calculate-ajax');
    });

    // Speed Standard
    Route::prefix('speed')->name('speed.')->group(function () {
        Route::get('/', [SpeedStandardController::class, 'index'])->name('index');
        Route::post('/', [SpeedStandardController::class, 'store'])->name('store');
        Route::get('/{id}', [SpeedStandardController::class, 'show'])->name('show');
        Route::put('/{id}', [SpeedStandardController::class, 'update'])->name('update');
        Route::delete('/{id}', [SpeedStandardController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle-status', [SpeedStandardController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/{id}/test-data', [SpeedStandardController::class, 'testData'])->name('test-data');
        Route::post('/{id}/save-test-data', [SpeedStandardController::class, 'saveTestData'])->name('save-test-data');
        Route::post('/calculate-ajax', [SpeedStandardController::class, 'calculateAjax'])->name('calculate-ajax');
    });

    // Length / Dimension Standard
    Route::prefix('length')->name('length.')->group(function () {
        Route::get('/', [LengthStandardController::class, 'index'])->name('index');
        Route::post('/', [LengthStandardController::class, 'store'])->name('store');
        Route::get('/{id}', [LengthStandardController::class, 'show'])->name('show');
        Route::put('/{id}', [LengthStandardController::class, 'update'])->name('update');
        Route::delete('/{id}', [LengthStandardController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle-status', [LengthStandardController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/{id}/test-data', [LengthStandardController::class, 'testData'])->name('test-data');
        Route::post('/{id}/save-test-data', [LengthStandardController::class, 'saveTestData'])->name('save-test-data');
        Route::post('/calculate-ajax', [LengthStandardController::class, 'calculateAjax'])->name('calculate-ajax');
    });

    // Temperature Standard
    Route::prefix('temperature')->name('temperature.')->group(function () {
        Route::get('/', [TemperatureStandardController::class, 'index'])->name('index');
        Route::post('/', [TemperatureStandardController::class, 'store'])->name('store');
        Route::get('/{id}', [TemperatureStandardController::class, 'show'])->name('show');
        Route::put('/{id}', [TemperatureStandardController::class, 'update'])->name('update');
        Route::delete('/{id}', [TemperatureStandardController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle-status', [TemperatureStandardController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/{id}/test-data', [TemperatureStandardController::class, 'testData'])->name('test-data');
        Route::post('/{id}/save-test-data', [TemperatureStandardController::class, 'saveTestData'])->name('save-test-data');
        Route::post('/calculate-ajax', [TemperatureStandardController::class, 'calculateAjax'])->name('calculate-ajax');
    });

    // Pressure Standard
    Route::prefix('pressure')->name('pressure.')->group(function () {
        Route::get('/', [PressureStandardController::class, 'index'])->name('index');
        Route::post('/', [PressureStandardController::class, 'store'])->name('store');
        Route::get('/{id}', [PressureStandardController::class, 'show'])->name('show');
        Route::put('/{id}', [PressureStandardController::class, 'update'])->name('update');
        Route::delete('/{id}', [PressureStandardController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle-status', [PressureStandardController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/{id}/test-data', [PressureStandardController::class, 'testData'])->name('test-data');
        Route::post('/{id}/save-test-data', [PressureStandardController::class, 'saveTestData'])->name('save-test-data');
        Route::post('/calculate-ajax', [PressureStandardController::class, 'calculateAjax'])->name('calculate-ajax');
    });

    // Caliper Standard
    Route::prefix('caliper')->name('caliper.')->group(function () {
        Route::get('/', [CaliperStandardController::class, 'index'])->name('index');
        Route::post('/', [CaliperStandardController::class, 'store'])->name('store');
        Route::get('/{id}', [CaliperStandardController::class, 'show'])->name('show');
        Route::put('/{id}', [CaliperStandardController::class, 'update'])->name('update');
        Route::delete('/{id}', [CaliperStandardController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle-status', [CaliperStandardController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/{id}/test-data', [CaliperStandardController::class, 'testData'])->name('test-data');
        Route::post('/{id}/save-test-data', [CaliperStandardController::class, 'saveTestData'])->name('save-test-data');
        Route::post('/calculate-ajax', [CaliperStandardController::class, 'calculateAjax'])->name('calculate-ajax');
    });

    // LUX Standard
    Route::prefix('lux')->name('lux.')->group(function () {
        Route::get('/', [LuxStandardController::class, 'index'])->name('index');
        Route::post('/', [LuxStandardController::class, 'store'])->name('store');
        Route::get('/{id}', [LuxStandardController::class, 'show'])->name('show');
        Route::put('/{id}', [LuxStandardController::class, 'update'])->name('update');
        Route::delete('/{id}', [LuxStandardController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle-status', [LuxStandardController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/api/active', [LuxStandardController::class, 'getActiveStandardsJson'])->name('active-json');
    });

    // Sound Standard
    Route::prefix('sound')->name('sound.')->group(function () {
        Route::get('/', [SoundStandardController::class, 'index'])->name('index');
        Route::post('/', [SoundStandardController::class, 'store'])->name('store');
        Route::get('/{id}', [SoundStandardController::class, 'show'])->name('show');
        Route::put('/{id}', [SoundStandardController::class, 'update'])->name('update');
        Route::delete('/{id}', [SoundStandardController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle-status', [SoundStandardController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/api/active', [SoundStandardController::class, 'getActiveStandardsJson'])->name('active-json');
    });

    // Tachometer Standard
    Route::prefix('tachometer')->name('tachometer.')->group(function () {
        Route::get('/', [TachometerStandardController::class, 'index'])->name('index');
        Route::post('/', [TachometerStandardController::class, 'store'])->name('store');
        Route::get('/{id}', [TachometerStandardController::class, 'show'])->name('show');
        Route::put('/{id}', [TachometerStandardController::class, 'update'])->name('update');
        Route::delete('/{id}', [TachometerStandardController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle-status', [TachometerStandardController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/api/active', [TachometerStandardController::class, 'getActiveStandardsJson'])->name('active-json');
    });

    // Glassware (Measuring Cylinder) Standard
    Route::prefix('glassware')->name('glassware.')->group(function () {
        Route::get('/', [GlasswareStandardController::class, 'index'])->name('index');
        Route::post('/', [GlasswareStandardController::class, 'store'])->name('store');
        Route::get('/{id}', [GlasswareStandardController::class, 'show'])->name('show');
        Route::put('/{id}', [GlasswareStandardController::class, 'update'])->name('update');
        Route::delete('/{id}', [GlasswareStandardController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle-status', [GlasswareStandardController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/api/active', [GlasswareStandardController::class, 'getActiveStandardsJson'])->name('active-json');
    });

    // Volumetric Flask Standard
    Route::prefix('volumetric_flask')->name('volumetric_flask.')->group(function () {
        Route::get('/', [VolumetricFlaskStandardController::class, 'index'])->name('index');
        Route::post('/', [VolumetricFlaskStandardController::class, 'store'])->name('store');
        Route::get('/{id}', [VolumetricFlaskStandardController::class, 'show'])->name('show');
        Route::put('/{id}', [VolumetricFlaskStandardController::class, 'update'])->name('update');
        Route::delete('/{id}', [VolumetricFlaskStandardController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle-status', [VolumetricFlaskStandardController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/api/active', [VolumetricFlaskStandardController::class, 'getActiveStandardsJson'])->name('active-json');
    });

    // Angle Standard
    Route::prefix('angle')->name('angle.')->group(function () {
        Route::get('/', [AngleStandardController::class, 'index'])->name('index');
        Route::post('/', [AngleStandardController::class, 'store'])->name('store');
        Route::get('/{id}', [AngleStandardController::class, 'show'])->name('show');
        Route::get('/{id}/sr-details', [AngleStandardController::class, 'srDetails'])->name('sr-details');
        Route::get('/{id}/angle-details', [AngleStandardController::class, 'getAngleDetails'])->name('angle-details');
        Route::get('/angle-details/{detailId}', [AngleStandardController::class, 'getAngleDetail'])->name('angle-details.get');
        Route::put('/{id}', [AngleStandardController::class, 'update'])->name('update');
        Route::delete('/{id}', [AngleStandardController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle-status', [AngleStandardController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/{id}/download-sample-csv', [AngleStandardController::class, 'downloadSampleCsv'])->name('download-sample-csv');
        Route::post('/{id}/import-angle-details', [AngleStandardController::class, 'importAngleDetails'])->name('import-angle-details');
        Route::post('/{id}/angle-details', [AngleStandardController::class, 'storeAngleDetail'])->name('angle-details.store');
        Route::put('/angle-details/{detailId}', [AngleStandardController::class, 'updateAngleDetail'])->name('angle-details.update');
        Route::delete('/angle-details/{detailId}', [AngleStandardController::class, 'destroyAngleDetail'])->name('angle-details.destroy');
    });
});

// Digital Lux Meter Certificate
Route::middleware(['auth', 'permission:certificates'])->prefix('lux')->name('lux.')->group(function () {
    Route::get('/', [LuxCertificateController::class, 'index'])->name('index');
    Route::post('/calculate-row', [LuxCertificateController::class, 'calculateRow'])->name('calculate-row');
    Route::post('/preview', [LuxCertificateController::class, 'previewPdf'])->name('preview');
    Route::post('/save', [LuxCertificateController::class, 'store'])->name('save');
    Route::get('/download-preview/{filename}', [LuxCertificateController::class, 'downloadPreview'])->name('download-preview');
});

// Sound Level Meter Certificate
Route::middleware(['auth', 'permission:certificates'])->prefix('sound')->name('sound.')->group(function () {
    Route::get('/', [SoundCertificateController::class, 'index'])->name('index');
    Route::post('/calculate-row', [SoundCertificateController::class, 'calculateRow'])->name('calculate-row');
    Route::post('/preview', [SoundCertificateController::class, 'previewPdf'])->name('preview');
    Route::post('/save', [SoundCertificateController::class, 'store'])->name('save');
    Route::get('/download-preview/{filename}', [SoundCertificateController::class, 'downloadPreview'])->name('download-preview');
});

// Tachometer Calibration Certificate
Route::middleware(['auth', 'permission:certificates'])->prefix('tachometer')->name('tachometer.')->group(function () {
    Route::get('/', [TachometerCertificateController::class, 'index'])->name('index');
    Route::post('/calculate-row', [TachometerCertificateController::class, 'calculateRow'])->name('calculate-row');
    Route::post('/preview', [TachometerCertificateController::class, 'previewPdf'])->name('preview');
    Route::post('/save', [TachometerCertificateController::class, 'store'])->name('save');
    Route::get('/download-preview/{filename}', [TachometerCertificateController::class, 'downloadPreview'])->name('download-preview');
});

// Glassware - Measuring Cylinder Calibration Certificate
Route::middleware(['auth', 'permission:certificates'])->prefix('glassware')->name('glassware.')->group(function () {
    Route::get('/', [GlasswareCertificateController::class, 'index'])->name('index');
    Route::post('/calculate-row', [GlasswareCertificateController::class, 'calculateRow'])->name('calculate-row');
    Route::post('/preview', [GlasswareCertificateController::class, 'previewPdf'])->name('preview');
    Route::post('/save', [GlasswareCertificateController::class, 'store'])->name('save');
    Route::get('/download-preview/{filename}', [GlasswareCertificateController::class, 'downloadPreview'])->name('download-preview');
});

// Volumetric Flask Calibration Certificate
Route::middleware(['auth', 'permission:certificates'])->prefix('volumetric-flask')->name('volumetric_flask.')->group(function () {
    Route::get('/', [VolumetricFlaskCertificateController::class, 'index'])->name('index');
    Route::post('/calculate-row', [VolumetricFlaskCertificateController::class, 'calculateRow'])->name('calculate-row');
    Route::post('/preview', [VolumetricFlaskCertificateController::class, 'previewPdf'])->name('preview');
    Route::post('/save', [VolumetricFlaskCertificateController::class, 'store'])->name('save');
    Route::get('/download-preview/{filename}', [VolumetricFlaskCertificateController::class, 'downloadPreview'])->name('download-preview');
});

// Digital Angle Protractor / Bevel Protractor Certificate
Route::middleware(['auth', 'permission:certificates'])->prefix('angle')->name('angle.')->group(function () {
    Route::get('/', [AngleCertificateController::class, 'index'])->name('index');
    Route::post('/calculate-row', [AngleCertificateController::class, 'calculateRow'])->name('calculate-row');
    Route::post('/preview', [AngleCertificateController::class, 'previewPdf'])->name('preview');
    Route::post('/save', [AngleCertificateController::class, 'store'])->name('save');
    Route::get('/download-preview/{filename}', [AngleCertificateController::class, 'downloadPreview'])->name('download-preview');
});

// Speed / Time / Temp / Length Standard
Route::middleware(['auth', 'permission:standards'])->prefix('speedtimetemplength')->name('speedtimetemplength.')->group(function () {
    Route::get('/', [SpeedTimeTempLenght::class, 'index'])->name('index');
    Route::post('/', [SpeedTimeTempLenght::class, 'store'])->name('store');
    Route::get('/{id}', [SpeedTimeTempLenght::class, 'show'])->name('show');
    Route::get('/{id}/sr-details', [SpeedTimeTempLenght::class, 'srDetails'])->name('sr-details');
    Route::get('/{id}/weight-details', [SpeedTimeTempLenght::class, 'getWeightDetails'])->name('weight-details');
    Route::get('/weight-details/{detailId}', [SpeedTimeTempLenght::class, 'getWeightDetail'])->name('weight-details.get');
    Route::put('/{id}', [SpeedTimeTempLenght::class, 'update'])->name('update');
    Route::delete('/{id}', [SpeedTimeTempLenght::class, 'destroy'])->name('destroy');
    Route::post('/{id}/toggle-status', [SpeedTimeTempLenght::class, 'toggleStatus'])->name('toggle-status');
    Route::get('/{id}/download-weight-sample-csv', [SpeedTimeTempLenght::class, 'downloadWeightSampleCsv'])->name('download-weight-sample-csv');
    Route::post('/{id}/import-weight-details', [SpeedTimeTempLenght::class, 'importWeightDetails'])->name('import-weight-details');
    Route::post('/{id}/weight-details', [SpeedTimeTempLenght::class, 'storeWeightDetail'])->name('weight-details.store');
    Route::put('/weight-details/{detailId}', [SpeedTimeTempLenght::class, 'updateWeightDetail'])->name('weight-details.update');
    Route::delete('/weight-details/{detailId}', [SpeedTimeTempLenght::class, 'destroyWeightDetail'])->name('weight-details.destroy');
    Route::post('/preview-from-form', [SpeedTimeTempLenght::class, 'previewFromForm'])->name('preview-from-form');
    Route::get('/download-preview/{filename}', [SpeedTimeTempLenght::class, 'downloadPreview'])->name('download-preview');
    Route::get('/preview/download/{filename}', [SpeedTimeTempLenght::class, 'downloadPreview'])->name('preview.download');
});

// Pressure / Time / Length Standard
Route::middleware(['auth', 'permission:standards'])->prefix('pressuretimelength')->name('pressuretimelength.')->group(function () {
    Route::get('/', [PressureTimeLenght::class, 'index'])->name('index');
    Route::post('/', [PressureTimeLenght::class, 'store'])->name('store');
    Route::get('/{id}', [PressureTimeLenght::class, 'show'])->name('show');
    Route::get('/{id}/sr-details', [PressureTimeLenght::class, 'srDetails'])->name('sr-details');
    Route::get('/{id}/weight-details', [PressureTimeLenght::class, 'getWeightDetails'])->name('weight-details');
    Route::get('/weight-details/{detailId}', [PressureTimeLenght::class, 'getWeightDetail'])->name('weight-details.get');
    Route::put('/{id}', [PressureTimeLenght::class, 'update'])->name('update');
    Route::delete('/{id}', [PressureTimeLenght::class, 'destroy'])->name('destroy');
    Route::post('/{id}/toggle-status', [PressureTimeLenght::class, 'toggleStatus'])->name('toggle-status');
    Route::get('/{id}/download-weight-sample-csv', [PressureTimeLenght::class, 'downloadWeightSampleCsv'])->name('download-weight-sample-csv');
    Route::post('/{id}/import-weight-details', [PressureTimeLenght::class, 'importWeightDetails'])->name('import-weight-details');
    Route::post('/{id}/weight-details', [PressureTimeLenght::class, 'storeWeightDetail'])->name('weight-details.store');
    Route::put('/weight-details/{detailId}', [PressureTimeLenght::class, 'updateWeightDetail'])->name('weight-details.update');
    Route::delete('/weight-details/{detailId}', [PressureTimeLenght::class, 'destroyWeightDetail'])->name('weight-details.destroy');
    Route::post('/preview-from-form', [PressureTimeLenght::class, 'previewFromForm'])->name('preview-from-form');
    Route::get('/download-preview/{filename}', [PressureTimeLenght::class, 'downloadPreview'])->name('download-preview');
    Route::get('/preview/download/{filename}', [PressureTimeLenght::class, 'downloadPreview'])->name('preview.download');
});

// Digital Caliper Certificate
Route::middleware(['auth', 'permission:certificates'])->prefix('caliper')->name('caliper.')->group(function () {
    Route::get('/', [CaliperCertificateController::class, 'index'])->name('index');
    Route::post('/store', [CaliperCertificateController::class, 'store'])->name('store');
    Route::post('/preview-from-form', [CaliperCertificateController::class, 'previewFromForm'])->name('preview-from-form');
    Route::get('/download-preview/{filename}', [CaliperCertificateController::class, 'downloadPreview'])->name('download-preview');
    Route::get('/preview/download/{filename}', [CaliperCertificateController::class, 'downloadPreview'])->name('preview.download');
});

// Oven Standard
Route::middleware(['auth', 'permission:standards'])->prefix('oven')->name('oven.')->group(function () {
    Route::get('/', [OvenController::class, 'index'])->name('index');
    Route::get('incubator', [OvenController::class, 'incubator'])->name('incubator');
    Route::post('/', [OvenController::class, 'store'])->name('store');
    Route::get('/{id}', [OvenController::class, 'show'])->name('show');
    Route::get('/{id}/sr-details', [OvenController::class, 'srDetails'])->name('sr-details');
    Route::get('/{id}/weight-details', [OvenController::class, 'getWeightDetails'])->name('weight-details');
    Route::get('/weight-details/{detailId}', [OvenController::class, 'getWeightDetail'])->name('weight-details.get');
    Route::put('/{id}', [OvenController::class, 'update'])->name('update');
    Route::delete('/{id}', [OvenController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/toggle-status', [OvenController::class, 'toggleStatus'])->name('toggle-status');
    Route::get('/{id}/download-weight-sample-csv', [OvenController::class, 'downloadWeightSampleCsv'])->name('download-weight-sample-csv');
    Route::post('/{id}/import-weight-details', [OvenController::class, 'importWeightDetails'])->name('import-weight-details');
    Route::post('/{id}/weight-details', [OvenController::class, 'storeWeightDetail'])->name('weight-details.store');
    Route::put('/weight-details/{detailId}', [OvenController::class, 'updateWeightDetail'])->name('weight-details.update');
    Route::delete('/weight-details/{detailId}', [OvenController::class, 'destroyWeightDetail'])->name('weight-details.destroy');
    Route::post('/preview-from-form', [OvenController::class, 'previewFromForm'])->name('preview-from-form');
    Route::get('/download-preview/{filename}', [OvenController::class, 'downloadPreview'])->name('download-preview');
});

// ============================================================
// CERTIFICATES — agents + admin by default; Admin can grant to users
// ============================================================
Route::middleware(['auth', 'permission:certificates'])->prefix('certificates')->name('certificates.')->group(function () {
    Route::get('/home', [CertificateController::class, 'home'])->name('home');
    Route::get('/', [CertificateController::class, 'index'])->name('index');
    Route::get('/get-next-number', [CertificateController::class, 'getNextNumber'])->name('get-next-number');
    Route::get('/create', [CertificateController::class, 'create'])->name('create');
    Route::post('/', [CertificateController::class, 'store'])->name('store');
    Route::get('/{id}', [CertificateController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [CertificateController::class, 'edit'])->name('edit');
    Route::put('/{id}', [CertificateController::class, 'update'])->name('update');
    Route::delete('/{id}', [CertificateController::class, 'destroy'])->name('destroy');
    Route::get('/{id}/download', [CertificateController::class, 'download'])->name('download');
    Route::post('/{id}/send-email', [CertificateController::class, 'sendEmail'])->name('send-email');
    Route::get('/{id}/print', [CertificateController::class, 'print'])->name('print');
    Route::post('/get-linearity-points', [CertificateController::class, 'getLinearityPoints'])->name('get-linearity-points');
    Route::get('/certificates/{id}/print-view', [CertificateController::class, 'print'])->name('certificates.print-view');
    Route::post('/preview-from-form', [CertificateController::class, 'previewFromForm'])->name('preview-from-form');
    Route::post('/{id}/regenerate-pdf', [CertificateController::class, 'regeneratePdf'])->name('regenerate-pdf');
    Route::get('/download-preview/{filename}', [CertificateController::class, 'downloadPreview'])->name('download-preview');
    Route::get('/{id}/audit-logs', [CertificateController::class, 'auditLogs'])->name('audit-logs');

    // Dead Weight 200g Calibration Certificate
    Route::prefix('dead-weight-200g')->name('dead_weight_200g.')->group(function () {
        Route::get('/', [DeadWeightCertificateController::class, 'index'])->name('index');
        Route::get('/create', [DeadWeightCertificateController::class, 'create'])->name('create');
        Route::post('/calculate-point', [DeadWeightCertificateController::class, 'calculatePoint'])->name('calculate-point');
        Route::post('/calculate-air-density', [DeadWeightCertificateController::class, 'calculateAirDensity'])->name('calculate-air-density');
        Route::post('/preview', [DeadWeightCertificateController::class, 'previewPdf'])->name('preview');
        Route::post('/save', [DeadWeightCertificateController::class, 'store'])->name('save');
        Route::get('/download-preview/{filename}', [DeadWeightCertificateController::class, 'downloadPreview'])->name('download-preview');
    });
});

// Direct alias routes for dead-weight-200g certificates
Route::middleware(['auth', 'permission:certificates'])->group(function () {
    Route::get('/certificates/dead-weight-200g', [DeadWeightCertificateController::class, 'create']);
    Route::get('/certificates/dead-weight', [DeadWeightCertificateController::class, 'create']);
});

// ============================================================
// REFERENCE STANDARDS — agents + admin by default; Admin can grant to users
// ============================================================
Route::middleware(['auth', 'permission:reference-standards'])->prefix('reference-standards')->name('reference-standards.')->group(function () {
    Route::get('/', [ReferenceStandardController::class, 'index'])->name('index');
    Route::get('/create', [ReferenceStandardController::class, 'create'])->name('create');
    Route::get('/get-list', [ReferenceStandardController::class, 'getList'])->name('get-list');
    Route::get('/{id}', [ReferenceStandardController::class, 'show'])->name('show');
    Route::post('/', [ReferenceStandardController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [ReferenceStandardController::class, 'edit'])->name('edit');
    Route::put('/{id}', [ReferenceStandardController::class, 'update'])->name('update');
    Route::delete('/{id}', [ReferenceStandardController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/toggle-status', [ReferenceStandardController::class, 'toggleStatus'])->name('toggle-status');
});

// ============================================================
// INVOICES — saved under Pages -> Invoice
// ============================================================
Route::middleware(['auth'])->prefix('invoices')->name('invoices.')->group(function () {
    Route::get('/', [InvoiceController::class, 'index'])->name('index');
    Route::get('/{id}', [InvoiceController::class, 'show'])->name('show');
    Route::get('/{id}/pdf', [InvoiceController::class, 'downloadPdf'])->name('pdf');
    Route::post('/{id}/mark-paid', [InvoiceController::class, 'markPaid'])->name('mark-paid');
    Route::post('/{id}/resend', [InvoiceController::class, 'resendEmail'])->name('resend');
    Route::delete('/{id}', [InvoiceController::class, 'destroy'])->name('destroy');
});

// ============================================================
// MAILBOX — agents + admin by default; Admin can grant to users
// ============================================================
Route::middleware(['auth', 'permission:mailbox'])->prefix('mailbox')->name('mailbox.')->group(function () {
    Route::get('/', [App\Http\Controllers\MailboxController::class, 'index'])->name('index');
    Route::get('/compose', [App\Http\Controllers\MailboxController::class, 'compose'])->name('compose');
    Route::post('/send', [App\Http\Controllers\MailboxController::class, 'send'])->name('send');
    Route::post('/save-draft', [App\Http\Controllers\MailboxController::class, 'saveDraft'])->name('save-draft');
    Route::post('/{id}/toggle-star', [App\Http\Controllers\MailboxController::class, 'toggleStar'])->name('toggle-star');
    Route::post('/move-to-folder', [App\Http\Controllers\MailboxController::class, 'moveToFolder'])->name('move-to-folder');
    Route::post('/{id}/label', [App\Http\Controllers\MailboxController::class, 'setLabel'])->name('set-label');
    Route::get('/{id}', [App\Http\Controllers\MailboxController::class, 'show'])->name('show');
    Route::delete('/{id}', [App\Http\Controllers\MailboxController::class, 'destroy'])->name('destroy');
});

// ============================================================
// AGENT DASHBOARD
// ============================================================
Route::middleware(['auth', 'role:agent'])->group(function () {
    Route::get('/agent/dashboard', [AgentController::class, 'AgentDashboard'])->name('agent.dashboard');
});

// ============================================================
// USER (COMPANY ACCOUNT) DASHBOARD
// ============================================================
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'userDashboard'])->name('user.dashboard');
});
