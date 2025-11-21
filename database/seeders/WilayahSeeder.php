<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Kelurahan;

class WilayahSeeder extends Seeder
{
    public function run()
    {
        // Kabupaten Bandung
        $bandung = Kabupaten::create(['nama_kabupaten' => 'Bandung']);
        
        $kecCicendo = Kecamatan::create(['kabupaten_id' => $bandung->id, 'nama_kecamatan' => 'Cicendo']);
        Kelurahan::create(['kecamatan_id' => $kecCicendo->id, 'nama_kelurahan' => 'Arjuna']);
        Kelurahan::create(['kecamatan_id' => $kecCicendo->id, 'nama_kelurahan' => 'Husein Sastranegara']);
        Kelurahan::create(['kecamatan_id' => $kecCicendo->id, 'nama_kelurahan' => 'Pajajaran']);
        
        $kecSukasari = Kecamatan::create(['kabupaten_id' => $bandung->id, 'nama_kecamatan' => 'Sukasari']);
        Kelurahan::create(['kecamatan_id' => $kecSukasari->id, 'nama_kelurahan' => 'Gegerkalong']);
        Kelurahan::create(['kecamatan_id' => $kecSukasari->id, 'nama_kelurahan' => 'Isola']);
        Kelurahan::create(['kecamatan_id' => $kecSukasari->id, 'nama_kelurahan' => 'Sarijadi']);
        
        $kecCoblong = Kecamatan::create(['kabupaten_id' => $bandung->id, 'nama_kecamatan' => 'Coblong']);
        Kelurahan::create(['kecamatan_id' => $kecCoblong->id, 'nama_kelurahan' => 'Cipaganti']);
        Kelurahan::create(['kecamatan_id' => $kecCoblong->id, 'nama_kelurahan' => 'Dago']);
        Kelurahan::create(['kecamatan_id' => $kecCoblong->id, 'nama_kelurahan' => 'Lebak Gede']);
        
        // Kabupaten Cimahi
        $cimahi = Kabupaten::create(['nama_kabupaten' => 'Cimahi']);
        
        $kecUtara = Kecamatan::create(['kabupaten_id' => $cimahi->id, 'nama_kecamatan' => 'Cimahi Utara']);
        Kelurahan::create(['kecamatan_id' => $kecUtara->id, 'nama_kelurahan' => 'Citeureup']);
        Kelurahan::create(['kecamatan_id' => $kecUtara->id, 'nama_kelurahan' => 'Cibabat']);
        Kelurahan::create(['kecamatan_id' => $kecUtara->id, 'nama_kelurahan' => 'Cigugur Tengah']);
        
        $kecTengah = Kecamatan::create(['kabupaten_id' => $cimahi->id, 'nama_kecamatan' => 'Cimahi Tengah']);
        Kelurahan::create(['kecamatan_id' => $kecTengah->id, 'nama_kelurahan' => 'Baros']);
        Kelurahan::create(['kecamatan_id' => $kecTengah->id, 'nama_kelurahan' => 'Cimahi']);
        Kelurahan::create(['kecamatan_id' => $kecTengah->id, 'nama_kelurahan' => 'Padasuka']);
        
        // Kabupaten Bandung Barat
        $bandungBarat = Kabupaten::create(['nama_kabupaten' => 'Bandung Barat']);
        
        $kecPadalarang = Kecamatan::create(['kabupaten_id' => $bandungBarat->id, 'nama_kecamatan' => 'Padalarang']);
        Kelurahan::create(['kecamatan_id' => $kecPadalarang->id, 'nama_kelurahan' => 'Padalarang']);
        Kelurahan::create(['kecamatan_id' => $kecPadalarang->id, 'nama_kelurahan' => 'Ciburuy']);
        Kelurahan::create(['kecamatan_id' => $kecPadalarang->id, 'nama_kelurahan' => 'Kertamukti']);
        
        $kecNgamprah = Kecamatan::create(['kabupaten_id' => $bandungBarat->id, 'nama_kecamatan' => 'Ngamprah']);
        Kelurahan::create(['kecamatan_id' => $kecNgamprah->id, 'nama_kelurahan' => 'Ngamprah']);
        Kelurahan::create(['kecamatan_id' => $kecNgamprah->id, 'nama_kelurahan' => 'Cimareme']);
        Kelurahan::create(['kecamatan_id' => $kecNgamprah->id, 'nama_kelurahan' => 'Gadobangkong']);
    }
}
