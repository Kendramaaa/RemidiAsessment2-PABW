<?php

namespace Modules\Sensor\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Sensor\Models\Sensor;

class SensorDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_sensor' => 'SN-LBG-01', 'jenis_sensor' => 'Kelembapan Tanah', 'lokasi_lahan' => 'Lembang Blok A', 'deskripsi' => 'Sensor kelembapan lahan hortikultura dataran tinggi', 'ambang_batas' => 45],
            ['nama_sensor' => 'SN-PGL-02', 'jenis_sensor' => 'Suhu', 'lokasi_lahan' => 'Pangalengan Kebun 1', 'deskripsi' => 'Pemantauan suhu udara lahan kentang', 'ambang_batas' => 28],
            ['nama_sensor' => 'SN-CWD-03', 'jenis_sensor' => 'pH', 'lokasi_lahan' => 'Ciwidey Stroberi Utara', 'deskripsi' => 'Sensor tingkat keasaman tanah media tanam stroberi', 'ambang_batas' => 6],
            ['nama_sensor' => 'SN-BJS-04', 'jenis_sensor' => 'Curah Hujan', 'lokasi_lahan' => 'Bojongsoang Sawah Timur', 'deskripsi' => 'Penakar curah hujan otomatis area persawahan', 'ambang_batas' => 100],
            ['nama_sensor' => 'SN-SRG-05', 'jenis_sensor' => 'Kelembapan Tanah', 'lokasi_lahan' => 'Soreang Terpadu 2', 'deskripsi' => 'Monitoring irigasi tetes cabai merah', 'ambang_batas' => 50],
            ['nama_sensor' => 'SN-RCK-06', 'jenis_sensor' => 'pH', 'lokasi_lahan' => 'Rancaekek Blok C', 'deskripsi' => 'Sensor pH tanah sawah tadah hujan', 'ambang_batas' => 7],
            ['nama_sensor' => 'SN-MJL-07', 'jenis_sensor' => 'Suhu', 'lokasi_lahan' => 'Majalaya Greenhouse 1', 'deskripsi' => 'Sensor suhu dalam rumah kaca melon', 'ambang_batas' => 32],
            ['nama_sensor' => 'SN-CCL-08', 'jenis_sensor' => 'Curah Hujan', 'lokasi_lahan' => 'Cicalengka Lereng Selatan', 'deskripsi' => 'Pemantau curah hujan kawasan palawija', 'ambang_batas' => 90],
            ['nama_sensor' => 'SN-BJR-09', 'jenis_sensor' => 'Kelembapan Tanah', 'lokasi_lahan' => 'Banjaran Blok B', 'deskripsi' => 'Sensor kelembapan akar tanaman tomat', 'ambang_batas' => 48],
            ['nama_sensor' => 'SN-CPR-10', 'jenis_sensor' => 'Suhu', 'lokasi_lahan' => 'Ciparay Lahan Padi 3', 'deskripsi' => 'Sensor mikroklimat lahan padi organik', 'ambang_batas' => 30],
            ['nama_sensor' => 'SN-KTS-11', 'jenis_sensor' => 'pH', 'lokasi_lahan' => 'Kertasari Hulu', 'deskripsi' => 'Sensor pH tanah sayuran dataran tinggi', 'ambang_batas' => 6],
            ['nama_sensor' => 'SN-PCM-12', 'jenis_sensor' => 'Curah Hujan', 'lokasi_lahan' => 'Pacet Kebun Sayur', 'deskripsi' => 'Sensor curah hujan harian otomatis', 'ambang_batas' => 85],
        ];

        foreach ($data as $item) {
            Sensor::updateOrCreate(['nama_sensor' => $item['nama_sensor']], $item);
        }
    }
}
