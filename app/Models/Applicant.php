<?php

namespace App\Models;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Permission\Traits\HasPermissions;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class Applicant extends Authenticatable implements Auditable
{

    use Notifiable, HasRoles, HasPermissions;
    use \OwenIt\Auditing\Auditable;

    protected $guard_name = 'applicant';

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
