<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DimLoanController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\DimSectorController;
use App\Http\Controllers\DimBorrowerController;
use App\Http\Controllers\FactPaymentController;
use App\Http\Controllers\LoanSnapshotController;
use App\Http\Controllers\FactProtfolioController;
use App\Http\Controllers\FactLoanSnapshotController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

//LoanSnapshot Route
Route::get('/loan-snapshots', [LoanSnapshotController::class, 'index']);
Route::get('/loan-snapshots/{id}', [LoanSnapshotController::class, 'show']);
// Route::post('/loan-snapshots', [LoanSnapshotController::class, 'store']);


//DimBorrower Route
Route::get('/dim-borrower', [DimBorrowerController::class, 'index']);
Route::get('/dim-borrower/{id}', [DimBorrowerController::class, 'show']);


//DimLoan Route
Route::get('/dim-loan', [DimLoanController::class, 'index']);
Route::get('/dim-loan/{id}', [DimLoanController::class, 'show']);

//DimLoan Sector
Route::get('/dim-sector', [DimSectorController::class, 'index']);
Route::get('/dim-sector/{id}', [DimSectorController::class, 'show']);


//FactLoanSnapshot Route
Route::get('/fact-loan-snapshots', [FactLoanSnapshotController::class, 'index']);
Route::get('/fact-loan-snapshots/{id}', [FactLoanSnapshotController::class, 'show']);


//FactPayemnt Route
Route::get('/fact-payment', [FactPaymentController::class, 'index']);
Route::get('/fact-payment/{id}', [FactPaymentController::class, 'show']);

//FactPayemnt Route
Route::get('/fact-protfolio', [FactProtfolioController::class, 'index']);
Route::get('/fact-protfolio/{id}', [FactProtfolioController::class, 'show']);

//Analytic Route
Route::get('/borrower-default-percentage',[AnalyticsController::class, 'borrowerDefaultPercentage']);
