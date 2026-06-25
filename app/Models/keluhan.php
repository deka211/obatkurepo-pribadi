<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class keluhan extends Model
{
    use HasFactory;
    protected $table = 'keluhan';
    protected $primaryKey = 'id_keluhan';
    
     protected $fillable = [
        'id_pasien',
        'isi_keluhan',
        'tanggal_keluhan',
        'status_tanggapan',
    ];

     protected $casts = [
        'tanggal_keluhan' => 'date',
    ];

    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'id_pasien', 'id_pasien');
    }
}
