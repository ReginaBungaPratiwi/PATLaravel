<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $primaryKey = 'username'; // natural PK
    public    $incrementing = false;
    protected $keyType      = 'string';

    protected $fillable = [
        'username',
        'password',
        'role',
        'remember_token',
    ];

    protected $hidden   = ['password', 'remember_token'];
    public    $timestamps = true;

    // Mutator otomatis hash password
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = \Illuminate\Support\Facades\Hash::make($value);
    }

    /* ――― RELATIONS ――― */
    public function guru()  { return $this->hasOne(Guru::class,  'username_user', 'username'); }
    public function murid() { return $this->hasOne(Murid::class, 'username_user', 'username'); }
}