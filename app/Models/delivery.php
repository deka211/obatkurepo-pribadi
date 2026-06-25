<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class delivery extends Model
{
    use HasFactory;
    protected $table = 'delivery';
    protected $primaryKey = 'id_delivery';

    protected $fillable = [
        'id_admin',
        'id_pasien',
        'tanggal_pengiriman',
        'status_pengiriman',
    ];

    protected $casts = [
        'tanggal_pengiriman' => 'datetime',
    ];

      public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

      public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'id_pasien', 'id_pasien');
    }

     public function detailDelivery()
    {
        return $this->hasMany(DetailDelivery::class, 'id_delivery', 'id_delivery');
    }
}
