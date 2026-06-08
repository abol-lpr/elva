<?php

use Illuminate\Support\Facades\Route;
use Modules\File\app\Http\Controllers\FileController;

Route::prefix('files')->group(function () {
    Route::get('/' , [FileController::class , 'index'])->name('file.index');
    Route::post('upload', [FileController::class, 'upload'])->name('file.upload');
    Route::get('download/{file}', [FileController::class, 'download'])->name('file.download');
    Route::get('delete/{file}', [FileController::class, 'delete'])->name('file.delete');
});
