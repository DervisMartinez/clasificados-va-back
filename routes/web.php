<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\DeletedAccountController;
use App\Http\Controllers\Clasificados\ClasificadoController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;




Route::get('/', function () {
    return redirect('panel/login');
});


Route::middleware(['web','auth'])->group(function () {

    // Rutas de usuario
    Route::get('/user', function (Request $request) {
        return response()->json([

            'status' => 'success',
            'data' => $request->user(),
        ]);
    });
    Route::delete('/user', [DeletedAccountController::class, 'destroy']);
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);

    // Rutas de clasificados
    Route::post('/clasificados', [ClasificadoController::class, 'store']);
    Route::put('/clasificados/{id}', [ClasificadoController::class, 'update']);
    Route::patch('/clasificados/{id}', [ClasificadoController::class, 'update']);
    Route::delete('/clasificados/{id}', [ClasificadoController::class, 'destroy']);
});
