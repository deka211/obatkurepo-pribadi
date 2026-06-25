<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pasien extends Model
{
    use HasFactory;
    protected $table = 'pasien';
    protected $primaryKey = 'id_pasien';   

    protected $fillable = [
        'nama_pasien',
        'alamat',
        'no_hp',
    ];

     public function delivery()
    {
        return $this->hasMany(Delivery::class, 'id_pasien', 'id_pasien');
    }

     public function keluhan()
    {
        return $this->hasMany(Keluhan::class, 'id_pasien', 'id_pasien');
    }
}
