<?php

use App\Http\Controllers\addLinkController as ControllersAddLinkController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Master\AddDepartmentController;
use App\Http\Controllers\Master\AddLinkController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LinksController;
use App\Http\Middleware\AdminMiddleware;

// -------------------------------------------------------------------------------------------------- //
// Routes for the application
// -------------------------------------------------------------------------------------------------- //

//Home
Route::get('/', [dashboardController::class, 'index'])->name('dashboard');

//Login
Route::get('/login', [authController::class, 'index'])->name('login');
Route::post('/login', [authController::class, 'login'])->name('login.post');

//Logout
Route::post('/logout', [authController::class, 'logout'])->name('logout');

// Contact
Route::get('/contact', [contactController::class, 'index'])->name('contact');

//Links
Route::get('/links', [LinksController::class, 'index'])->name('links.index');
Route::get('/links/{slug}', [LinksController::class, 'showByDepartment'])->name('links.byDepartment');

// Test export route without middleware
Route::get('/addLink/export', [addLinkController::class, 'export'])->name('links.export.test');

// --------------------------------------MASTER-------------------------------------------------- //

Route::middleware([AdminMiddleware::class])->group(function () {
    // Departments
    Route::get('/addDepartment', [addDepartmentController::class, 'index'])->name('adddepartment');
    Route::post('/addDepartment', [addDepartmentController::class, 'store'])->name('departments.store');

    // Links
    Route::get('/addLink', [addLinkController::class, 'index'])->name('addlink');
    Route::get('/addLink/export', [addLinkController::class, 'export'])->name('links.export');
    Route::post('/addLink', [addLinkController::class, 'store'])->name('links.store');  
    Route::get('/addLink/create', [addLinkController::class, 'create'])->name('links.create');
    Route::put('/addLink/{id}', [addLinkController::class, 'update'])->name('links.update');
    Route::delete('/addLink/{id}', [addLinkController::class, 'destroy'])->name('links.destroy');
});
