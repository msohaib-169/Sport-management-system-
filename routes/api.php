<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MatchResultController;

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

// Match Results API Routes - For ML training data
Route::prefix('match-results')->middleware('auth:sanctum')->group(function () {
    Route::get('/', [MatchResultController::class, 'index'])->name('match-results.index');
    Route::get('/{matchResult}', [MatchResultController::class, 'show'])->name('match-results.show');
    Route::post('/', [MatchResultController::class, 'store'])->name('match-results.store');
    Route::patch('/{matchResult}', [MatchResultController::class, 'update'])->name('match-results.update');
    Route::delete('/{matchResult}', [MatchResultController::class, 'destroy'])->name('match-results.destroy');
    Route::post('/send-to-ml', [MatchResultController::class, 'sendPendingToML'])->name('match-results.send-to-ml');
    Route::get('/export/training-data', [MatchResultController::class, 'getTrainingDataExport'])->name('match-results.export-training');
});
