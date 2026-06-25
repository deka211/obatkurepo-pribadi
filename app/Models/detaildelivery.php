<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class detaildelivery extends Model
{
    use HasFactory;
    protected $table = 'detail_delivery';
    protected $primaryKey = 'id_detail_delivery';

    protected $fillable = [
        'id_delivery',
        'id_obat',
        'jumlah',
    ];

     public function delivery()
    {
        return $this->belongsTo(Delivery::class, 'id_delivery', 'id_delivery');
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'id_obat', 'id_obat');
    }

}
