<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/admin/students', function () {
//     return response()->json([
//         'message' => 'Bienvenue dans l\'espace administratif.',
//         'students' => [
//             'Achille',
//             'Jean',
//             'Marie',
//         ],
//     ]);
// })->middleware('campus.key');

Route::prefix('admin')
    ->middleware('campus.key')
    ->group(function () {
        Route::get('/students', function () {
            return response()->json([
                'students' => ['Jean', 'Jacques'],
            ]);
        });

        Route::get('/teachers', function () {
            return response()->json([
                'teachers' => ['Peter', 'Louis'],
            ]);
        });

        Route::get('/statistics', function () {
            return response()->json([
                'students_count' => 150,
                'teachers_count' => 12,
            ]);
        });
    });

Route::get('/events/club', function () {
    return response()->json([
        'message' => 'Bienvenu au club',
    ]);
})->middleware('age:18');

Route::get('/events/private', function () {
    return response()->json([
        'message' => "Bienvenu à l'event privé",
    ]);
})->middleware('age:21');

Route::get('/courses/intermediate', function () {
    return response()->json([
        'message' => 'Vous avez acces au cours du niveau intermédiare. Bravo !!!',
    ]);
})->middleware('level:2');

Route::get('/courses/advanced', function () {
    return response()->json([
        'message' => 'Vous avez acces au cours du niveau avancé. Bravo !!!',
    ]);
})->middleware('level:3');

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/students', [StudentController::class, 'index'])->name('students.index');

    Route::post('/students', [StudentController::class, 'store']);

    Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');

    // Route::put('/students/{student}', [StudentController::class, 'udpdateFull']);

    Route::patch('/students/{student}', [StudentController::class, 'update']);

    Route::delete('/students/{student}', [StudentController::class, 'destroy']);

    Route::get('/students/level/{level}', [StudentController::class, 'find']);

    Route::post('/students/{student}/profile-photo', [StudentController::class, 'uploadProfilePhoto']);

    Route::post('/logout', [AuthController::class, 'logout']);



    Route::post('/users', [UserController::class, 'store']);

    Route::get('/users', [UserController::class, 'index']);

    Route::get('/users/{user}', [UserController::class, 'show']);

    Route::patch('/users/{user}', [UserController::class, 'update']);

    Route::delete('/users/{user}', [UserController::class, 'destroy']);


});



Route::post('/login', [AuthController::class, 'login'])
    // ->middleware('campus.key')
    ->name('login');

Route::get('/me', [AuthController::class, 'me'])
    ->middleware('auth:sanctum');

