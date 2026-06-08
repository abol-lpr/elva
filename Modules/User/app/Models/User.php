<?php

namespace Modules\User\app\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class User extends Model{

    use HasApiTokens;
    protected $fillable = [
        'name',
        'password',
        'email',
        'phone_number',
    ];
}
