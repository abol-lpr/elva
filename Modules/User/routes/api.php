<?php

use Illuminate\Support\Facades\Route;

use Modules\User\app\Http\Controllers\UserController;


Route::prefix("User")->group(function () {
    Route::post('/login', [Modules\User\app\Http\Controllers\Auth\LoginController::class, 'login'])->name('login');
    Route::post('/register', [Modules\User\app\Http\Controllers\Auth\RegisterController::class, 'register'])->name('register');

    Route::get("GetAllUser", [UserController::class, 'GetAllUsers'])->name('user.GetAllUser');

    Route::post("addRole", [UserController::class, 'addRole'])->name('user.addRole');
    Route::post("removeRole", [UserController::class, 'removeRole'])->name('user.removeRole');

    Route::post("destroy/{user_id}", [UserController::class, 'destroy'])->name('user.destroy');
    Route::post("manualVerify/{user_id]", [UserController::class, 'manualVerify'])->name('user.manualVerify');
});
