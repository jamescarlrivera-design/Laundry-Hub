<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaundryRequestController;
use App\Http\Controllers\RequestItemController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PickupInformationController;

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
});



Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource('employees', AdminController::class)
            ->only(['index', 'create', 'store', 'show', 'edit', 'update']);
        
        Route::get('/branches/create', [BranchController::class, 'create'])
            ->name('branches.create');

        Route::get('/branches/edit/{branch}', [BranchController::class, 'edit'])
            ->name('branches.edit');

        Route::post('/branches/store', [BranchController::class, 'store'])
            ->name('branches.store');

        Route::put('/branches/{branch}', [BranchController::class, 'update'])
            ->name('branches.update');

        Route::get('/branches/index', [BranchController::class, 'index'])
            ->name('branches.index');

        Route::get('/branches/{branch}', [BranchController::class, 'show'])
            ->name('branches.show');






        Route::get('/services', [ServiceController::class, 'index'])
            ->name('services.index');

        Route::get('/services/create', [ServiceController::class, 'create'])
            ->name('services.create');

        Route::post('/services/store', [ServiceController::class, 'store'])
            ->name('services.store');

        Route::get('/services/edit/{service}', [ServiceController::class, 'edit'])
            ->name('services.edit');

        Route::put('/services/update/{service}', [ServiceController::class, 'update'])
            ->name('services.update');




        Route::get('/requests', [LaundryRequestController::class, 'adminIndex'])
            ->name('requests.index');

        Route::get('/requests/{laundryRequest}', [LaundryRequestController::class, 'adminShow'])
            ->name('requests.show');

        Route::put('/requests/{laundryRequest}', [LaundryRequestController::class, 'adminUpdate'])
            ->name('requests.update');

        Route::delete('/requests/{laundryRequest}', [LaundryRequestController::class, 'adminDestroy'])
            ->name('requests.destroy');
    });


Route::middleware(['auth'])->group(function () {

    // Admin Dashboard
    Route::get('/admin/dashboard', [
        DashboardController::class,
        'adminDashboard'
    ])->middleware('role:admin')
        ->name('admin.dashboard');

    // Staff Dashboard
    Route::get('/staff/dashboard', [
        DashboardController::class,
        'staffDashboard'
    ])->middleware('role:staff')
        ->name('staff.dashboard');

    // Customer Dashboard
    Route::get('/customer/dashboard', [
        DashboardController::class,
        'customerDashboard'
    ])->middleware('role:customer')
        ->name('customer.dashboard');

});





Route::middleware(['auth', 'role:staff'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function () {


        Route::get('/staff/dashboard', [LaundryRequestController::class, 'staffDashboard'])
            ->name('dashboard');

        Route::get('/staff/services', [ServiceController::class, 'staffindex'])
            ->name('services.index');


        Route::patch(
            '/requests/{laundryRequest}/status',
            [LaundryRequestController::class, 'staffupdate']
        )->name('requests.update-status');


        Route::get('/requests', [LaundryRequestController::class, 'staffindex'])
            ->name('requests.index');

        Route::get('/requests/{request}', [LaundryRequestController::class, 'staffShow'])
            ->name('requests.show');





    });


Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {
        //to show requests order

        Route::resource(
            'pickup-informations',
            PickupInformationController::class
        )->except(['show']);
        
        Route::get('/requests/create', [LaundryRequestController::class, 'customercreate'])
            ->name('requests.create');


        Route::get('/requests', [LaundryRequestController::class, 'customerindex'])
            ->name('requests.index');

        Route::get('/requests/{laundryRequest}', [LaundryRequestController::class, 'customershow'])
            ->name('requests.show');

        Route::post('/requests', [LaundryRequestController::class, 'customerstore'])
            ->name('requests.store');
        // end 
    
        //Requests items
        Route::get(
            '/requests/{laundryRequest}/items',
            [RequestItemController::class, 'index']
        )->name('requests.items.index');

        Route::get(
            '/requests/{laundryRequest}/items/{item}',
            [RequestItemController::class, 'show']
        )->name('requests.items.show');

        Route::post(
            '/requests/{laundryRequest}/items',
            [RequestItemController::class, 'store']
        )->name('requests.items.store');
        //end
    

        // view branches
        Route::get('/branches', [BranchController::class, 'customerindex'])
            ->name('branches.index');

        Route::get(
            '/branches/{branch}/services',
            [LaundryRequestController::class, 'branchServices']
        )->name('branches.services');

        // for view services 
        Route::get('/services', [ServiceController::class, 'customerIndex'])
            ->name('services.index');






    });

Route::middleware('auth')->group(function () {
    Route::post(
        '/laundry-requests',
        [LaundryRequestController::class, 'store']
    )->name('laundry-requests.store');
});

require __DIR__ . '/auth.php';
