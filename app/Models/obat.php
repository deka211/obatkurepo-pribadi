<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class obat extends Model
{
    use HasFactory;
    protected $table = 'obat';
    protected $primaryKey = 'id_obat';

    protected $fillable = [
        'nama_obat',
        'stok_tersedia',
        'stok_minimum',
        'jenis_obat',
        'tanggal_kedaluarsa',
        'status_stok',
    ];

    protected $casts = [
        'tanggal_kedaluarsa' => 'date',
    ];

     public function detailPengadaan()
    {
        return $this->hasMany(DetailPengadaan::class, 'id_obat', 'id_obat');
    }

    public function detailDelivery()
    {
        return $this->hasMany(DetailDelivery::class, 'id_obat', 'id_obat');
    }
}
