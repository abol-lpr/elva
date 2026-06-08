<?php
use Illuminate\Support\Facades\Route;
use Modules\Product\app\Http\Controllers\ProductController;
use Modules\Product\app\Http\Controllers\VariantController;

Route::prefix('Product')->group(function () {
    Route::apiResource('', ProductController::class);
    Route::apiResource('Variant', VariantController::class);
});
