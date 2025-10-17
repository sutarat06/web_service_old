<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StudentController;


// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// //การ rotute ข้อมูลผู้ใช้ ที่ต้องการมีการ Login ก่อน
// Route::get(['middleware' => 'auth:sanctum'],
//  function () {
//    Route::resource('students', StudentsController::class); 
// });


Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', function () {
        return auth()->user();
    });

    Route::resource('students', StudentController::class);  ;

    Route::get('/profile', function () {
        return ['message' => 'This is profile'];
    });
});

Route::post('register', [AuthController::class, 'register'])
    ->name('api.register');
    

Route::post('login', [AuthController::class, 'login'])
    ->name('api.login');

