<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InvestmentController;
use App\Http\Controllers\EquityController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\BrokerController;
use App\Http\Controllers\Api\SubBrokerController;
use App\Http\Controllers\Api\CustomerController;

// Customer Routes
Route::prefix('customers')->group(function () {
    Route::get('/', [CustomerController::class, 'index']);           // GET /api/customers
    Route::post('/', [CustomerController::class, 'store']);          // POST /api/customers
    Route::get('/{customer}', [CustomerController::class, 'show']);  // GET /api/customers/{id}
    Route::put('/{customer}', [CustomerController::class, 'update']); // PUT /api/customers/{id}
    Route::delete('/{customer}', [CustomerController::class, 'destroy']); // DELETE /api/customers/{id}
});

// Investment Routes
Route::prefix('investments')->group(function () {
    Route::get('/', [InvestmentController::class, 'index']);           // GET /api/investments
    Route::post('/', [InvestmentController::class, 'store']);          // POST /api/investments
    Route::get('/summary', [InvestmentController::class, 'summary']);  // GET /api/investments/summary
    Route::get('/{investment}', [InvestmentController::class, 'show']); // GET /api/investments/{id}
    Route::put('/{investment}', [InvestmentController::class, 'update']); // PUT /api/investments/{id}
    Route::delete('/{investment}', [InvestmentController::class, 'destroy']); // DELETE /api/investments/{id}
});

// Equity Routes
Route::prefix('equities')->group(function () {
    Route::get('/', [EquityController::class, 'index']);           // GET /api/equities
    Route::post('/', [EquityController::class, 'store']);          // POST /api/equities
    Route::get('/{equity}', [EquityController::class, 'show']);    // GET /api/equities/{id}
    Route::put('/{equity}', [EquityController::class, 'update']);   // PUT /api/equities/{id}
    Route::delete('/{equity}', [EquityController::class, 'destroy']); // DELETE /api/equities/{id}
});

// Protected API Routes
Route::middleware('auth:sanctum')->group(function () {
    
    // Order Routes
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel']);
    Route::get('/order-book', [OrderController::class, 'orderBook']);
    Route::get('/positions', [OrderController::class, 'position']);
    
    // Broker Routes
    Route::get('/broker/sub-brokers', [BrokerController::class, 'subBrokers']);
    Route::get('/broker/customers', [BrokerController::class, 'customers']);
    Route::get('/broker/reports/turnover', [BrokerController::class, 'turnoverReport']);
    
    // Sub-Broker Routes
    Route::get('/sub-broker/customers', [SubBrokerController::class, 'customers']);
    Route::get('/sub-broker/commission', [SubBrokerController::class, 'commission']);
    
    // Customer Routes
    Route::get('/customer/holdings', [CustomerController::class, 'holdings']);
    Route::get('/customer/portfolio', [CustomerController::class, 'portfolio']);
    Route::get('/customer/statement', [CustomerController::class, 'statement']);
});

// API Information Route (optional)
Route::get('/', function () {
    return response()->json([
        'message' => 'Investment API',
        'version' => '1.0.0',
        'endpoints' => [
            'customers' => '/api/customers',
            'investments' => '/api/investments',
            'equities' => '/api/equities'
        ]
    ]);
});