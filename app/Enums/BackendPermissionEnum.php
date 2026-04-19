<?php

namespace App\Enums;
enum BackendPermissionEnum: string
{
    case MANAGE_BACKEND_DASHBOARD = 'manage backend dashboard';
    case MANAGE_SETTINGS = 'manage-settings';
    case MANAGE_PRIMARY_SETTINGS = 'manage-primary-settings';
    case MANAGE_USERS = 'manage users';

}
