<?php

namespace App\Models\Admin;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class AdminUser extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    //protected $table    = 'admin_users';
    protected $guard  = 'admin_user';
    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'email',
        'password',
    ];

}
