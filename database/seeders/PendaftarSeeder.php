<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Pendaftar;
use App\Models\DataSiswa;
use App\Models\DataOrtu;
use App\Models\AsalSekolah;
use App\Models\PendaftarBerkas;
use Faker\Factory as Faker;

class PendaftarSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');
        $jurusanIds = [1, 2, 3, 4, 5];
        $status = ['SUBMIT', 'ADM_PASS', 'ADM_REJECT', 'PAID', 'LULUS', 'TIDAK_LULUS'];
        
        // Koordinat Bandung
        $baseLat = -6.9147;
        $baseLng = 107.6098;

        for ($i = 1; $i <= 100; $i++) {
            $userId = User::create([
                'name' => $faker->name,
                'email' => $faker->unique()->safeEmail,
                'password' => Hash::make('password123'),
                'role' => 'pendaftar'
            ])->id;

            $jurusanId = $faker->randomElement($jurusanIds);
            $statusPendaftar = $faker->randomElement($status);
            
            // Generate latitude dan longitude acak di sekitar Bandung
            $latitude = $baseLat + ($faker->randomFloat(5, -0.1, 0.1));
            $longitude = $baseLng + ($faker->randomFloat(5, -0.1, 0.1));

            $pendaftar = Pendaftar::create([
                'nomor_pendaftaran' => 'PMB' . str_pad($i, 5, '0', STR_PAD_LEFT),
                'user_id' => $userId,
                'jurusan_id' => $jurusanId,
                'status' => $statusPendaftar,
                'nilai_rata' => $faker->randomFloat(2, 70, 100),
                'latitude' => $latitude,
                'longitude' => $longitude
            ]);

            // Data Siswa
            DataSiswa::create([
                'pendaftar_id' => $pendaftar->id,
                'nisn' => $faker->numerify('##########'),
                'nik' => $faker->numerify('################'),
                'nama_lengkap' => $faker->name,
                'jenis_kelamin' => $faker->randomElement(['L', 'P']),
                'tanggal_lahir' => $faker->date(),
                'tempat_lahir' => $faker->city,
                'alamat' => $faker->address,
                'no_hp' => $faker->phoneNumber
            ]);

            // Data Orang Tua
            DataOrtu::create([
                'pendaftar_id' => $pendaftar->id,
                'nama_ayah' => $faker->name,
                'nik_ayah' => $faker->numerify('################'),
                'pekerjaan_ayah' => $faker->jobTitle,
                'penghasilan_ayah' => $faker->randomElement(['< 1jt', '1-3jt', '3-5jt', '5-10jt', '>10jt']),
                'no_hp_ayah' => $faker->phoneNumber,
                'nama_ibu' => $faker->name,
                'nik_ibu' => $faker->numerify('################'),
                'pekerjaan_ibu' => $faker->jobTitle,
                'penghasilan_ibu' => $faker->randomElement(['< 1jt', '1-3jt', '3-5jt', '5-10jt', '>10jt']),
                'no_hp_ibu' => $faker->phoneNumber,
                'alamat' => $faker->address
            ]);

            // Asal Sekolah
            AsalSekolah::create([
                'pendaftar_id' => $pendaftar->id,
                'nama_sekolah' => $faker->company . ' SMP',
                'npsn' => $faker->numerify('########'),
                'alamat_sekolah' => $faker->address,
                'no_ijazah' => $faker->numerify('########'),
                'no_skhun' => $faker->numerify('########'),
                'nilai_un' => $faker->randomFloat(2, 70, 100),
                'nilai_rata' => $faker->randomFloat(2, 70, 100),
                'tahun_lulus' => $faker->year
            ]);

            // Berkas
            $jenisBerkas = ['IJAZAH', 'RAPOR', 'KIP', 'KKS', 'AKTA', 'KK', 'LAINNYA'];
            foreach ($jenisBerkas as $jenis) {
                PendaftarBerkas::create([
                    'pendaftar_id' => $pendaftar->id,
                    'jenis' => $jenis,
                    'file_path' => 'berkas/sample.pdf',
                    'valid' => $faker->boolean(70) // 70% valid
                ]);
            }
        }
    }
}