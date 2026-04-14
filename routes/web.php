<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ExpiryController;
use Illuminate\Support\Facades\Route;

// REMOVE these alias lines - they don't work in Laravel 12
// Route::aliasMiddleware('role', RoleMiddleware::class);
// Route::aliasMiddleware('permission', PermissionMiddleware::class);
// Route::aliasMiddleware('role_or_permission', RoleOrPermissionMiddleware::class);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Inventory routes
    Route::resource('inventory', InventoryController::class);
    
    Route::post('/inventory/send-low-stock-notifications', [InventoryController::class, 'sendLowStockNotifications'])
        ->name('inventory.send-low-stock-notifications');
    
    Route::post('/inventory/sell', [InventoryController::class, 'sell'])
        ->name('inventory.sell');
    
    Route::get('/inventory/receipt/{sale}', [InventoryController::class, 'generateReceipt'])
        ->name('inventory.receipt');

    // Report routes
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index')
        ->middleware('permission:reports.view');
    
    Route::get('/reports/preview', [ReportController::class, 'preview'])
        ->name('reports.preview')
        ->middleware('permission:reports.view');

    // Expiry Management Routes
    Route::get('/inventory/expiring-soon', [ExpiryController::class, 'expiringSoon'])->name('inventory.expiring-soon');
    Route::get('/inventory/expired', [ExpiryController::class, 'expired'])->name('inventory.expired');
    Route::get('/inventory/all-expiry', [ExpiryController::class, 'allExpiry'])->name('inventory.all-expiry');
    Route::get('/api/expiry-alerts', [ExpiryController::class, 'getExpiryAlerts'])->name('api.expiry-alerts');
    
    // Debug routes
    Route::get('/debug-expiry', function() {$allItems = \App\Models\Inventory::all();return view('inventory.debug', compact('allItems'));})->middleware('auth');

    Route::get('/test-expiry-data', function() {
    $now = Carbon\Carbon::now();
    
    echo "<h1>Expiry Data Test</h1>";
    echo "<p>Current Date: " . $now->format('Y-m-d H:i:s') . "</p>";
    
    echo "<h2>All Inventory Items:</h2>";
    $items = App\Models\Inventory::all();
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Item Name</th><th>Expiry Date</th><th>Is Null?</th><th>Is Expired?</th></tr>";
    
    foreach($items as $item) {
        $isNull = is_null($item->expiry_date);
        $isExpired = !$isNull && Carbon\Carbon::parse($item->expiry_date)->isPast();
        echo "<tr>";
        echo "<td>{$item->id}</td>";
        echo "<td>{$item->item_name}</td>";
        echo "<td>" . ($item->expiry_date ?? 'NULL') . "</td>";
        echo "<td>" . ($isNull ? 'YES' : 'NO') . "</td>";
        echo "<td style='color: " . ($isExpired ? 'red' : 'green') . ";'>" . ($isExpired ? 'EXPIRED' : 'Active') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<h2>Expired Drugs Query:</h2>";
    $expired = App\Models\Inventory::whereNotNull('expiry_date')
        ->where('expiry_date', '<', $now)
        ->get();
    echo "<p>Count: " . $expired->count() . "</p>";
    
    foreach($expired as $item) {
        echo "<p>- {$item->item_name} (Expires: {$item->expiry_date})</p>";
    }
    
    echo "<h2>Expiring Soon (90 days):</h2>";
    $expiring = App\Models\Inventory::whereNotNull('expiry_date')
        ->where('expiry_date', '<=', $now->copy()->addDays(90))
        ->where('expiry_date', '>', $now)
        ->get();
    echo "<p>Count: " . $expiring->count() . "</p>";
    
    foreach($expiring as $item) {
        $daysLeft = Carbon\Carbon::now()->diffInDays($item->expiry_date);
        echo "<p>- {$item->item_name} (Expires: {$item->expiry_date}) - {$daysLeft} days left</p>";} return "";})->middleware('auth');

    // Report routes
    Route::post('/reports/generate', [ReportController::class, 'generate'])
        ->name('reports.generate')
        ->middleware('permission:reports.generate');
    
    Route::get('/reports/view/{report}', [ReportController::class, 'view'])
        ->name('reports.view')
        ->middleware('permission:reports.view');

    // PATIENT ROUTES - Use resource controller
    Route::resource('patients', PatientController::class);

    // Test email route
    Route::get('/test-email', [InventoryController::class, 'sendLowStockNotifications'])->name('test.email');

    // Prescription routes
    Route::resource('prescriptions', PrescriptionController::class);

    // Admin routes
    Route::middleware('role:Admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('roles', RoleController::class);
        Route::resource('permissions', PermissionController::class);
    });
});

require __DIR__.'/auth.php';