<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class promo extends Model
{
    use HasFactory;
    
    protected $table = 'promo';
    protected $primaryKey = 'id_promo';

     protected $fillable = [
    'judul_promo',
    'deskripsi',
    'tanggal_mulai',
    'tanggal_selesai',
    'status',
    'gambar',
];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];
}
