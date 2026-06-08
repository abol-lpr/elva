<?php

namespace Modules\RolePermission\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\RolePermission\database\Factories\PermissionFactory;

class Permission extends \Spatie\Permission\Models\Permission
{
    use HasFactory;


    const PERMISSION_MANAGE_CATEGORY = 'manage_category';
    const PERMISSION_MANAGE_ROLE_PERMISSION = 'manage_role';
    const PERMISSION_MANAGE_USERS = 'manage_users';
    const PERMISSION_MANAGE_ADMIN = 'manage_admin';

    const PERMISSION_SUPPORT = 'support';
    const PERMISSION_FINANCIAL_SUPPORT = 'financial';
    const PERMISSION_TECH_SUPPORT = 'tech';

    static $permissions = [
        self::PERMISSION_SUPER_ADMIN,
        self::PERMISSION_MANAGE_CATEGORY,
        self::PERMISSION_MANAGE_ROLE_PERMISSION,
        self::PERMISSION_MANAGE_USERS,
        self::PERMISSION_MANAGE_ADMIN,
        self::PERMISSION_SUPPORT,
        self::PERMISSION_FINANCIAL_SUPPORT,
        self::PERMISSION_TECH_SUPPORT,
    ];

    const PERMISSION_SUPER_ADMIN = 'super_admin';
}
