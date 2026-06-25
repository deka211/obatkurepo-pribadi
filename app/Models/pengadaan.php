<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengadaan extends Model
{
    use HasFactory;

    protected $table = 'pengadaan';
    protected $primaryKey = 'id_pengadaan';
    public $timestamps = true;

    protected $fillable = [
        'id_admin',
        'tanggal_pengadaan',
        'total_biaya',
        'distributor',
    ];

    protected $casts = [
        'tanggal_pengadaan' => 'date',
        'total_biaya' => 'decimal:2',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    // aktifkan hanya jika tabel detail_pengadaan ada
    public function detailPengadaan()
    {
        return $this->hasMany(DetailPengadaan::class, 'id_pengadaan', 'id_pengadaan');
    }
}
