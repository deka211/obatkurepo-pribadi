<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPengadaan extends Model
{
    use HasFactory;

    protected $table = 'detail_pengadaan';
    protected $primaryKey = 'id_detail_pengadaan';

    protected $fillable = [
    'id_pengadaan',
    'nama_obat',
    'stok',
    'jumlah_biaya',
    'tanggal_masuk',
    'tanggal_kedaluwarsa',
];



    protected $casts = [
        'harga_satuan' => 'decimal:2',
        'tanggal_masuk' => 'date',
        'tanggal_kedaluarsa' => 'date',
    ];

    public function pengadaan()
    {
        return $this->belongsTo(
            Pengadaan::class,
            'id_pengadaan',
            'id_pengadaan'
        );
    
        return $this->harga;
    }
}
