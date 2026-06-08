<?php


namespace Modules\User\app\Providers;

use Modules\User\app\Models\User;
use Modules\User\app\Observers\UserObserver;
//use Modules\User\app\Policies\UserPolicy;
use Modules\User\database\Seeder\UserDatabaseSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\ServiceProvider;
// use Modules\RolePermission\app\Models\Permission;

class UserServiceProvider extends ServiceProvider {
    public function register(){
     //   config()->set('auth.providers.users.model' , User::class);
        \Illuminate\Support\Facades\Gate::policy(User::class, UserPolicy::class);
        \Illuminate\Support\Facades\Gate::before(function ($user) {
        //    return $user->hasPermissionTo(Permission::PERMISSION_SUPER_ADMIN) ? true : null;
        });

      //  DatabaseSeeder::$seeders[] = UserDatabaseSeeder::class;
    }

    public function boot()
    {
        User::observe(UserObserver::class);
        $this->loadRoutesFrom(__DIR__ . '/../../routes/api.php');
        $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');
    }
}
