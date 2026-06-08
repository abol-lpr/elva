<?php

namespace Modules\User\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\User\app\Http\Requests\AddRoleRequest;
use Modules\User\app\Http\Requests\UserUpdateRequest;
use app\Models\User;
use Modules\User\app\Repositories\UserRepositories;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public $repository;
    public function __construct(UserRepositories $repository){
        $this->repository = $repository;
    }


    public function GetAllUsers ()
    {
        Gate::authorize('index', User::class);
        return response()->json($this->repository->GetAllUsers());
    }

    public function addRole(AddRoleRequest $request)
    {
        Gate::authorize('addRole', User::class);
        $user = $this->repository->FindById($request->user_id);
         $user->assignRole($request->role);
        $message = 'Role added successfully for '.$user->name;
        return response()->json([
            'message' => $message,
        ]);
    }

    public function removeRole()
    {
        Gate::authorize('removeRole', User::class);
        $user = $this->repository->FindById(request()->user_id);
        $user->removeRole(request()->role);
        $message = 'Role removed successfully for '.$user->name;
        return response()->json([
            'message' => $message,
        ]);
    }

    public function Update(UserUpdateRequest $request , $user_id)
    {
        Gate::authorize('update', User::class);
        $this->repository->Update($user_id,$request);
        return response()->json([
            'message' => 'User updated successfully',
            'user' => $this->repository->FindById($user_id),
        ]);
    }

    public function destroy($user_id)
    {
        Gate::authorize('delete', User::class);
        $User = $this->repository->FindById($user_id);
        $User->delete();
        return response()->json([
            'message' => 'User deleted successfully',
        ]);
    }

    public function manualVerify($user_id)
    {
        Gate::authorize('manualVerify', User::class);
        $User = $this->repository->FindById($user_id);
        $User->markEmailAsVerified();
        return response()->json([
            'message' => 'User verified successfully',
        ]);
    }
}
