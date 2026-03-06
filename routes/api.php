<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClientController as ApiClientController;
use App\Http\Controllers\Api\DashboardController as ApiDashboardController;
use App\Http\Controllers\Api\InvoiceController as ApiInvoiceController;
use App\Http\Controllers\Api\ProjectController as ApiProjectController;
use App\Http\Controllers\Api\TaskController as ApiTaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group.
|
*/

// Public API routes
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);

// Protected API routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/user', [AuthController::class, 'user']);
    
    // Dashboard
    Route::get('/dashboard/statistics', [ApiDashboardController::class, 'statistics']);
    Route::get('/dashboard/monthly-revenue', [ApiDashboardController::class, 'monthlyRevenue']);
    Route::get('/dashboard/project-status', [ApiDashboardController::class, 'projectStatusDistribution']);
    
    // Clients
    Route::apiResource('clients', ApiClientController::class);
    
    // Projects
    Route::apiResource('projects', ApiProjectController::class);
    Route::get('/projects/client/{client}', [ApiProjectController::class, 'byClient']);
    
    // Tasks
    Route::apiResource('tasks', ApiTaskController::class);
    Route::patch('/tasks/{task}/status', [ApiTaskController::class, 'updateStatus']);
    
    // Invoices
    Route::apiResource('invoices', ApiInvoiceController::class);
    Route::patch('/invoices/{invoice}/mark-paid', [ApiInvoiceController::class, 'markAsPaid']);
});

