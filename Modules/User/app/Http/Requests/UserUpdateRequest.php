<?php

namespace Modules\User\app\Http\Requests;

use app\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserUpdateRequest extends FormRequest
{

    public function rules(): array
    {
        return [
            "name" => "required|string|min:3|max:100",
            "email" => "required|email|min:3|max:100",
            "status" => ["required" , Rule::in(User::$statuses) ],
            "password" => "nullable|min:6|max:30",
            "password_confirmation" => "nullable|same:password",
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
