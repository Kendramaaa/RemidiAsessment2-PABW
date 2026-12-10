<?php

namespace Modules\Sensor\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Laporan\Models\Laporan;

class Sensor extends Model
{
    use HasFactory;

    protected $table = 'sensors';

    protected $fillable = [
        'nama_sensor',
        'jenis_sensor',
        'lokasi_lahan',
        'deskripsi',
        'ambang_batas',
    ];

    public function laporans()
    {
        return $this->hasMany(Laporan::class, 'sensor_id');
    }
}
