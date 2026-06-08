<?php

namespace Modules\RolePermission\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\RolePermission\database\Factories\RoleFactory;

class Role extends \Spatie\Permission\Models\Role
{
    use HasFactory;

    const ROLE_SUPER_ADMIN = 'super_admin';
    const ROLE_ADMIN = 'admin';
    const ROLE_SUPPORT = 'support';
    const ROLE_FINANCIAL_SUPPORT = 'financial';
    const ROLE_TECH_SUPPORT = 'tech';

    static $roles = [
        self::ROLE_SUPER_ADMIN => [
            Permission::PERMISSION_SUPER_ADMIN
        ],
        self::ROLE_SUPPORT => [
            Permission::PERMISSION_SUPPORT,
            Permission::PERMISSION_FINANCIAL_SUPPORT,
            Permission::PERMISSION_TECH_SUPPORT,
        ],
        self::ROLE_FINANCIAL_SUPPORT => [
            Permission::PERMISSION_FINANCIAL_SUPPORT,
        ],
        self::ROLE_TECH_SUPPORT => [
            Permission::PERMISSION_TECH_SUPPORT,
        ],
        self::ROLE_ADMIN     => [
            Permission::PERMISSION_MANAGE_CATEGORY
        ],
    ];
}
