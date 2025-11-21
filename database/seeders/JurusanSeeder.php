<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jurusan;

class JurusanSeeder extends Seeder
{
    public function run()
    {
        $jurusan = [
            [
                'kode_jurusan' => 'TKJ',
                'nama_jurusan' => 'Teknik Komputer dan Jaringan',
                'kuota' => 36,
                'deskripsi' => 'Program keahlian yang mempelajari tentang cara instalasi PC, instalasi LAN, dan maintenance PC serta troubleshooting PC.'
            ],
            [
                'kode_jurusan' => 'RPL',
                'nama_jurusan' => 'Rekayasa Perangkat Lunak',
                'kuota' => 36,
                'deskripsi' => 'Program keahlian yang mempelajari dan mendalami semua cara-cara pengembangan perangkat lunak.'
            ],
            [
                'kode_jurusan' => 'MM',
                'nama_jurusan' => 'Multimedia',
                'kuota' => 36,
                'deskripsi' => 'Program keahlian yang mempelajari tentang penggunaan komputer untuk menyajikan data teks, suara, gambar, animasi, video dan film.'
            ],
            [
                'kode_jurusan' => 'TBSM',
                'nama_jurusan' => 'Teknik dan Bisnis Sepeda Motor',
                'kuota' => 36,
                'deskripsi' => 'Program keahlian yang mempelajari tentang perawatan dan perbaikan sepeda motor serta manajemen bisnis otomotif.'
            ],
            [
                'kode_jurusan' => 'OTKP',
                'nama_jurusan' => 'Otomatisasi dan Tata Kelola Perkantoran',
                'kuota' => 36,
                'deskripsi' => 'Program keahlian yang mempelajari tentang pengelolaan dan penyelenggaraan kegiatan operasional kantor.'
            ]
        ];

        foreach ($jurusan as $data) {
            Jurusan::updateOrCreate(
                ['kode_jurusan' => $data['kode_jurusan']],
                $data
            );
        }
    }
}