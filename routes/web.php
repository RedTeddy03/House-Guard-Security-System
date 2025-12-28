<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuardController;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\BulkTemplateController;
use App\Http\Controllers\BulkUploadController;
use App\Http\Controllers\FacilitiesController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VisitorController;

// Default route - show welcome page
Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::post('/custom-login', [LoginController::class, 'login'])->name('custom.login');
Route::post('/custom-logout', [LoginController::class, 'logout'])->name('custom.logout');

// Visitor route (no authentication required)
Route::get('/visitor', function () {
    return view('visitor.dashboard');
})->name('visitor.dashboard');

// Visitor API routes (no authentication required)
Route::post('/visitor/find-resident', [VisitorController::class, 'findResident'])->name('visitor.find.resident');
Route::post('/visitor/submit-request', [VisitorController::class, 'submitVisitRequest'])->name('visitor.submit.request');
Route::post('/visitor/search-code', [VisitorController::class, 'searchVisitorCode'])->name('visitor.search.code');

// Password change on first login
Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/password/change', [PasswordController::class, 'showChangeForm'])->name('password.change.form');
    Route::post('/password/change', [PasswordController::class, 'change'])->name('password.change.update');
});

// Resident actions on visitors
Route::post('/resident/visitors/{id}/approve', [VisitorController::class, 'approveVisitor'])->name('resident.visitors.approve');
Route::post('/resident/visitors/{id}/reject', [VisitorController::class, 'rejectVisitor'])->name('resident.visitors.reject');

// Admin routes group
Route::middleware(['auth', 'force.password.change', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/report-pdf', [AdminController::class, 'dashboardReport'])->name('dashboard.report.pdf');
    Route::get('/visitors', [AdminController::class, 'visitors'])->name('visitors.index');
    Route::get('/visitors/report-pdf', [AdminController::class, 'visitorReport'])->name('visitors.report.pdf');
    Route::get('/facilities', [FacilitiesController::class, 'index'])->name('facilities.index');
    Route::get('/facilities/add', function () {
        return view('admin.add-facilities');
    })->name('facilities.add');
    Route::post('/facilities', [FacilitiesController::class, 'store'])->name('facilities.store');
    Route::post('/facilities/set-hours', [FacilitiesController::class, 'setHours'])->name('facilities.sethours');
    Route::get('/facilities/{facility}', [FacilitiesController::class, 'show'])->name('facilities.show');
    Route::get('/facilities/{facility}/edit', [FacilitiesController::class, 'edit'])->name('facilities.edit');
    Route::put('/facilities/{facility}', [FacilitiesController::class, 'update'])->name('facilities.update');
    Route::delete('/facilities/{facility}', [FacilitiesController::class, 'destroy'])->name('facilities.destroy');
    Route::get('/residents', [ResidentController::class, 'index'])->name('residents.index');
    Route::get('/residents/add', function () {
        return view('admin.addResident');
    })->name('residents.create');
    Route::post('/residents', [ResidentController::class, 'store'])->name('residents.store');
    Route::put('/residents/{resident}', [ResidentController::class, 'update'])->name('residents.update');
    Route::patch('/residents/{resident}/status', [ResidentController::class, 'changeStatus'])->name('residents.changeStatus');
    Route::delete('/residents/{resident}', [ResidentController::class, 'destroy'])->name('residents.destroy');

    // Guards list page
    Route::get('/guards', [GuardController::class, 'index'])->name('guards.index');
    Route::get('/guards/add', function () { return view('admin.addGuard'); })->name('guards.create');
    Route::post('/guards', [GuardController::class, 'store'])->name('guards.store');
    Route::patch('/guards/{guard}', [GuardController::class, 'update'])->name('guards.update');
    Route::patch('/guards/{guard}/shift', [GuardController::class, 'updateShift'])->name('guards.updateShift');
    Route::delete('/guards/{guard}', [GuardController::class, 'destroy'])->name('guards.destroy');

    // Units & resident history (JSON APIs)
    Route::get('/units', [UnitController::class, 'index'])->name('units.index');
    Route::get('/units/{unit}', [UnitController::class, 'show'])->name('units.show');
    Route::post('/units/{unit}/assign-resident', [UnitController::class, 'assignResident'])->name('units.assignResident');
    Route::post('/units/{unit}/update-status', [UnitController::class, 'updateStatus'])->name('units.updateStatus');
    Route::get('/residents/history/{unit}', [UnitController::class, 'history'])->name('units.history');

    // Units pages (Blade views)
    Route::get('/units/list', [UnitController::class, 'indexPage'])->name('units.list.page');
    Route::get('/units/{unit}/details', [UnitController::class, 'showPage'])->name('units.details.page');

    // Bulk add guards & residents
    Route::get('/bulk-add', [BulkUploadController::class, 'showForm'])->name('bulk.add.form');
    Route::get('/bulk/template/{role}', [BulkTemplateController::class, 'download'])->name('bulk.template');
    Route::post('/bulk/upload/{role}', [BulkUploadController::class, 'upload'])->name('bulk.upload');
});

// Resident routes group
Route::middleware(['auth', 'force.password.change', 'role:resident'])->prefix('resident')->name('resident.')->group(function () {
    Route::get('/dashboard', [ResidentController::class, 'dashboard'])->name('dashboard');
    Route::get('/facilities', [ResidentController::class, 'facilities'])->name('facilities.index');
    //Visitor routes
    Route::get('/visitor/add', [ResidentController::class, 'showAddVisitorForm'])->name('visitor.add');
    Route::post('/visitor', [ResidentController::class, 'storeVisitor'])->name('visitor.store');
    Route::get('/visitor/qr/{visitor}', [ResidentController::class, 'showVisitorQr'])->name('visitor.qr');
    Route::get('/visitor/qr/{visitor}/pdf', [ResidentController::class, 'downloadVisitorQrPdf'])->name('visitor.qr.pdf');
    Route::get('/visitors', [ResidentController::class, 'visitorList'])->name('visitor.list');
    // Add a GET route for /visitor that redirects to visitor list
    Route::get('/visitor', function () {
        return redirect()->route('resident.visitor.list');
    })->name('visitor.index');

    // Booking pages & APIs
    Route::get('/booking', [\App\Http\Controllers\BookingController::class, 'showForm'])->name('booking.form');
    Route::get('/booking/facility/{facility}', [\App\Http\Controllers\BookingController::class, 'showFacility'])->name('booking.facility');
    Route::post('/booking', [\App\Http\Controllers\BookingController::class, 'store'])->name('booking.store');
    Route::get('/bookings', [\App\Http\Controllers\BookingController::class, 'list'])->name('booking.list');
    // Availability helpers (JSON)
    Route::get('/booking/courts', [\App\Http\Controllers\BookingController::class, 'getCourts'])->name('booking.courts');
    Route::get('/booking/slots', [\App\Http\Controllers\BookingController::class, 'getSlots'])->name('booking.slots');
});

// Guard routes group
Route::middleware(['auth', 'force.password.change', 'role:guard'])->prefix('guard')->name('guard.')->group(function () {
    Route::get('/dashboard', [GuardController::class, 'dashboard'])->name('dashboard');
    Route::get('/facilities', [GuardController::class, 'facilities'])->name('facilities.index');
    Route::get('/visitors', [GuardController::class, 'visitors'])->name('visitors.index');
    Route::get('/scan-qr', function () { return view('guard.scanqr'); })->name('scanqr');
    Route::get('/visitors/export-pdf', [GuardController::class, 'exportVisitorLogsPdf'])->name('visitors.export.pdf');
    Route::get('/visitors/export-excel', [GuardController::class, 'exportVisitorLogsExcel'])->name('visitors.export.excel');
    Route::post('/facilities/set-hours-template', [GuardController::class, 'setFacilityHoursFromTemplate'])->name('facilities.sethours.template');
});

// Verification endpoint (guards submit to this)
Route::post('/verify-visitor', [VisitorController::class, 'verify'])->name('visitor.verify');
// Parking auto-assign endpoint (called from modal button)
Route::post('/assign-parking', [VisitorController::class, 'assignParking'])->name('visitor.assignParking');
// Parking checkout endpoint
Route::post('/checkout-parking', [VisitorController::class, 'checkoutParking'])->name('visitor.checkoutParking');
// Parking manual-assign endpoint
Route::post('/manual-assign-parking', [VisitorController::class, 'manualAssignParking'])->name('visitor.manualAssignParking');

// General authenticated routes
Route::middleware(['auth', 'force.password.change'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['verified'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
