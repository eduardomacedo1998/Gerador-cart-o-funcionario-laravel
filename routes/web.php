<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EventController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\EmployeeController;

Route::get('/', [EventController::class, 'index']);

// Auth: register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Auth: login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Simple protected dashboard & logout
Route::middleware('auth')->group(function () {
	// Dashboard shows list of employees
	Route::get('/dashboard', [EmployeeController::class, 'index'])->name('dashboard');

	// Employees CRUD (minimal): create/store and preview
	Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
	Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
	Route::get('/employees/{employee}/preview', [EmployeeController::class, 'show'])->name('employees.preview');
	Route::get('/employees/{employee}/printable', [EmployeeController::class, 'printable'])->name('employees.printable');

	Route::post('/logout', function (Request $request) {
		Auth::logout();
		$request->session()->invalidate();
		$request->session()->regenerateToken();
		return redirect('/');
	})->name('logout');
});