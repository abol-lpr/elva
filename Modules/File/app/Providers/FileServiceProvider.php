<?php

namespace Modules\File\app\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\File\app\Services\Uploader\StorageManager;
use Modules\File\app\Services\Uploader\Uploader;

class FileServiceProvider extends ServiceProvider
{
    public function register(){

        Route::middleware('api')->prefix('api')->name('api.')->group(__DIR__.'/../../routes/api.php');

    }

    public function boot(){
        $this->loadRoutesFrom(__DIR__.'/../../routes/api.php');
        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');



        $this->app->bind(Uploader::class, function ($app) {
            return new Uploader(new StorageManager());
        });

    }
}
