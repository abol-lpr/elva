<?php

namespace Modules\User\app\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Modules\User\app\Models\User;
use Modules\User\app\Repositories\UserRepositories;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    protected $repository;
    public function __construct(UserRepositories $repositories)
    {
        $this->repository = $repositories;
    }
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email' ,
            'password' => 'required',
            'phone_number' => 'required',
        ]);

        $user = User::where('email' , $request->email)->first();
        if ($user) {
            return response()->json([
                'error' => 'User already exists'
            ] , 400);
        }

         $user = $this->repository->create($request);

        return response()->json([
            'user' => $user,
            'message' => 'User registered successfully'
        ]);
    }
}
