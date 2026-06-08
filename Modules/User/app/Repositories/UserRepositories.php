<?php

namespace Modules\User\app\Repositories;

use Modules\User\app\Models\User;
use Illuminate\Support\Facades\Hash;

class UserRepositories
{

    public function create($user)
    {
        return User::create([
            'name' => $user->name,
            'email' => $user->email,
            'password' => Hash::make($user->password),
            'phone_number' => $user->phone_number,
        ]);
    }
    public function GetAllUsers()
    {
        return User::with(['roles', 'permissions'])->get();
    }

    public function GetTeacher()
    {
        dd(User::permission('teach')->get());
    }

    public function FindById($id)
    {
        return User::find($id);
    }

    public function Update($user_id ,$request)
    {

        $update = [
            'name' => $request->name,
            'email' => $request->email,
            'headline' => $request->headline,
            'mobile' => $request->mobile,
            'password' => bcrypt($request->password),
            'user_name' => $request->user_name,
            'instagram' => $request->instagram,
            'facebook' => $request->facebook,
            'twitter' => $request->twitter,
            'github' => $request->github,
            'biography' => $request->biography,
            'status' => $request->status,
        ];

        if (!is_null($request->password)) {
            $update['password'] = bcrypt($request->password);
        }

        User::where('id', $user_id)->update($update);
    }
}
