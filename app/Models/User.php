<?php

namespace App\Models;

use App\Enums\GuardEnum;
use App\Enums\BackendPermissionEnum;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Spatie\Permission\Traits\HasPermissions;
use Spatie\Permission\Traits\HasRoles;
use Filament\Panel;

#[Fillable( [ 'name', 'email', 'password' ] )]
#[Hidden( [ 'password', 'remember_token' ] )]
class User extends Authenticatable implements Auditable, FilamentUser

{

    use HasFactory, Notifiable, HasRoles, HasPermissions;
    use \OwenIt\Auditing\Auditable;

    protected $connection = 'hrm';
    protected $guard_name = 'web';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function canAccessPanel( Panel $panel ): bool
    {
        if ( Role::where('name', GuardEnum::BACKEND->value)->exists() ) {
            {
                if ( $this->hasRole(GuardEnum::BACKEND->value) ) {

                    if ( Permission::where('name', BackendPermissionEnum::MANAGE_PRIMARY_SETTINGS->value)->exists() ) {

                        if ( $this->hasPermissionTo(BackendPermissionEnum::MANAGE_PRIMARY_SETTINGS->value) ) {
                            return true;
                        }
                    }

                }
            }

        }
        return false;
    }

}
