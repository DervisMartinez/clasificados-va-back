<?php

use League\Csv\Query\Row;
use Illuminate\Http\Request;
use Laravel\Sanctum\Sanctum;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Users\UserController;
use App\Http\Controllers\CelebrationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PasswordTokenController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\DeletedAccountController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Clasificados\CategoryController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\ClasificadoRelacionadoController;
use App\Http\Controllers\Clasificados\ClasificadoController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Team;

// Rutas públicas

//Autenticación
Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('email/reset-password', [NewPasswordController::class, 'store'])->name('password.store');
Route::post('email/forgot-password', [PasswordResetLinkController::class, 'store']);

// Rutas de clasificados públicas (listar y ver)
Route::get('/clasificados', [ClasificadoController::class, 'index']); //Listar todos
//Route::get('/clasificado/{id}', [ClasificadoController::class, 'show']); //Listar uno

Route::get('/clasificado/{slug?}', [ClasificadoController::class, 'show']);

Route::get('/clasificados/{slug}/relacionados-random', [ClasificadoController::class, 'relacionadosRandom']);


//Listar clasificados de un usuario por su ID
Route::get('/users/{id}/clasificados', [UserController::class, 'userWithClasificados']);

Route::get('/categories', [CategoryController::class, 'index']); //Listar categorias
Route::get('/plans', [PlanController::class, 'index']);
Route::get('/plans/active', [PlanController::class, 'active']);

 //Verificar si existe un token para un email (frontend)
Route::post('/check-password-token', [PasswordTokenController::class, 'checkToken']);


//Ruta del equipo de desarrollo
Route::get('/team', [Team::class, 'team']);


// Rutas protegidas por token Sanctum
Route::middleware('auth:sanctum')->group(function () {

    //Sesion
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);

    //Usuarios
    Route::get('/user',[UserController::class,'show']);
    Route::put('/user',[UserController::class,'update']);
    Route::delete('/user',[UserController::class,'destroy']);
    //Route::delete('/user', [DeletedAccountController::class, 'destroy']);
    Route::patch('/user/newsletter', [UserController::class, 'updateNewsletter']);



    Route::get('/user/clasificados', [ClasificadoController::class, 'myClasificados']); //Listar mis clasificados

     // Rutas de clasificados protegidas (crear, actualizar, eliminar)
    Route::prefix('clasificados')->group(function () {
    Route::post('/', [ClasificadoController::class, 'store']);       // Crear
    Route::put('/{id}', [ClasificadoController::class, 'update']);  // Actualizar
    Route::patch('/{id}', [ClasificadoController::class, 'update']); // Actualizar parcialmente
    Route::delete('/{id}', [ClasificadoController::class, 'destroy']); // Eliminar
    });


    //Rutas de apelaciones
    Route::post('/clasificado/{clasificado}/appeal', [App\Http\Controllers\AppealController::class, 'store']);
    Route::get('/user/appeals', [App\Http\Controllers\AppealController::class, 'myAppeals']);
    Route::post('/appeal/{appeal}/resolve', [App\Http\Controllers\AppealController::class, 'resolve'])
    ->middleware('can:manage-appeals'); // Solo administradores


    //Rutas de correos
    Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
     ->middleware(['auth', 'throttle:6,1']);

     Route::get('/email/verify/{id}/{hash}', VerifyEmailController::class)
    ->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');


    //Rutas de denuncias
    // Reportes de clasificados
    Route::post('/clasificado/{clasificado}/report', [ReportController::class, 'store']);
    Route::get('/reports', [ReportController::class, 'index'])->middleware('can:manage-reports');
    Route::patch('/report/{report}', [ReportController::class, 'update'])->middleware('can:manage-reports');

    //Notificaciones
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/unread', [NotificationController::class, 'unread']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);

    //Rutas de felicitaciones
    Route::post('/celebrations', [CelebrationController::class, 'store']);
    Route::get('/celebrations', [CelebrationController::class, 'index']);

});

