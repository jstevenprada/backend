<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';
    protected $fillable = [
        'user',
        'password',
        'name',
        'perfil_id',
        'email',
    ];
    protected $hidden = ['password'];
    public $timestamps = false;

    public function findForPassport(string $username): User
    {
        return $this->where('user', $username)->first();
    }
}
