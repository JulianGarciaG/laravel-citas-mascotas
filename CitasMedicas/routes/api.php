<?php

use App\Http\Controllers\CitaMedicaController;
use App\Models\CitaMedica;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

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
Route::prefix("v1")->get('/check-service', function () {
    return response()->json(["message"=>"Servicio READY"],Response::HTTP_OK);
});
Route::prefix("v1")->group(function () {
    Route::apiResource("citasMedicas", CitaMedicaController::class);
});

