<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\CustomerController;
use App\Http\Controllers\Web\EquityController;
use App\Http\Controllers\Web\InvestmentController;
use App\Http\Controllers\Web\OrderController;
use App\Http\Controllers\Web\SubBrokerController;
use App\Http\Controllers\Web\ReportController;
use App\Http\Controllers\Web\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ProfileController;

// ============ PUBLIC ROUTES ============

// Investment CRUD routes
Route::resource('investments', InvestmentController::class);

// Additional investment routes
Route::get('investments-summary', [InvestmentController::class, 'summary']);

// Customer Routes
Route::resource('customers', CustomerController::class);

// Equity Routes
Route::resource('equities', EquityController::class);

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ============ REGISTRATION ROUTES - FIXED ============
Route::get('/register/customer', [RegisterController::class, 'showCustomerForm'])->name('register.customer');
Route::get('/register/broker', [RegisterController::class, 'showBrokerForm'])->name('register.broker');
Route::get('/register/sub-broker', [RegisterController::class, 'showSubBrokerForm'])->name('register.sub-broker');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');

// ============ PROTECTED ROUTES ============
Route::middleware(['auth'])->group(function () {
    
    // Dashboard Routes
    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Order Routes
    Route::resource('orders', OrderController::class);
    
    // Generic Reports Route (for customers)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    
    // ============ PROFILE ROUTES ============
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'show'])->name('show');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [ProfileController::class, 'update'])->name('update');
        Route::get('/change-password', [ProfileController::class, 'changePassword'])->name('change-password');
        Route::put('/update-password', [ProfileController::class, 'updatePassword'])->name('update-password');
        Route::get('/kyc', [ProfileController::class, 'kyc'])->name('kyc');
        Route::post('/kyc/upload', [ProfileController::class, 'uploadKyc'])->name('kyc.upload');
    });
    
    // KYC Pending Page
    Route::get('/kyc-pending', function () {
        return view('kyc.pending');
    })->name('kyc.pending');
    
    // Customer Routes
    Route::middleware(['user.type:customer', 'kyc'])->prefix('customer')->name('customer.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'customerDashboard'])->name('dashboard');
        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
        Route::get('/reports', [ReportController::class, 'customerReports'])->name('reports');
    });
    
    // Sub-Broker Routes
    Route::middleware(['user.type:sub_broker'])->prefix('sub-broker')->name('sub-broker.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'subBrokerDashboard'])->name('dashboard');
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
        Route::post('/customers/{customer}/kyc-approve', [CustomerController::class, 'approveKyc'])->name('customers.kyc-approve');
        Route::get('/reports', [ReportController::class, 'subBrokerReports'])->name('reports');
    });
    
    // Broker Routes
    Route::middleware(['user.type:broker'])->prefix('broker')->name('broker.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'brokerDashboard'])->name('dashboard');
        Route::get('/sub-brokers', [SubBrokerController::class, 'index'])->name('sub-brokers.index');
        Route::get('/sub-brokers/{subBroker}', [SubBrokerController::class, 'show'])->name('sub-brokers.show');
        Route::post('/sub-brokers/{subBroker}/approve', [SubBrokerController::class, 'approve'])->name('sub-brokers.approve');
        Route::get('/reports', [ReportController::class, 'brokerReports'])->name('reports');
    });
    
    // Admin Routes
    Route::middleware(['user.type:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');
        Route::get('/brokers', [AdminController::class, 'brokers'])->name('brokers');
        Route::post('/brokers/{broker}/approve', [AdminController::class, 'approveBroker'])->name('brokers.approve');
        Route::get('/sub-brokers', [AdminController::class, 'subBrokers'])->name('sub-brokers');
        Route::get('/customers', [AdminController::class, 'customers'])->name('customers');
        Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    });
});