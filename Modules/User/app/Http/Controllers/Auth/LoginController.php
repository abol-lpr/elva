<?php

namespace Modules\User\app\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Modules\User\app\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $token = $user->createToken('AccessToken')->accessToken;
        return response()->json([
            'token' => $token->token,
            'user' => $user,
        ]);
    }

}
