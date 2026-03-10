<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // nama tabel
    protected $table = 'users';

    // primary key karena bukan "id"
    protected $primaryKey = 'UserID';

    // tidak pakai created_at & updated_at
    public $timestamps = false;

    // field yang boleh diisi
    protected $fillable = [
        'namalengkap',
        'username',
        'email',
        'password',
        'role'
    ];

    // field yang disembunyikan
    protected $hidden = [
        'password',
        'remember_token'
    ];
}