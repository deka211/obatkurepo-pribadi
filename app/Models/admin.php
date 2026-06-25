<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;    

class admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'admin';

    protected $primaryKey = 'id_admin';
    
    protected $fillable = [
        'nama_admin',
        'email_admin',
        'password_admin',
    ];

    protected $hidden = [
        'password_admin',
        'remember_token',
    ];

    protected $casts = [
        'password_admin' => 'hashed',
    ];


    public function getAuthPasswordName()
    {
        return 'password_admin';
    }

     public function pengadaan()
    {
        return $this->hasMany(pengadaan::class, 'id_admin', 'id_admin');
    }

    public function delivery()
    {
        return $this->hasMany(delivery::class, 'id_admin', 'id_admin');
    }
    
}
