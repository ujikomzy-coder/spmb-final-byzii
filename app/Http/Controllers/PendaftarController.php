<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Pendaftar;
use App\Models\DataSiswa;
use App\Models\DataOrtu;
use App\Models\AsalSekolah;
use App\Models\PendaftarBerkas;
use App\Models\Jurusan;

class PendaftarController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $pendaftar = $user->pendaftar;
        
        if (!$pendaftar) {
            // User baru yang belum mengisi form pendaftaran
            try {
                $jurusan = Jurusan::all();
                
                // Jika tidak ada data jurusan, buat data default
                if ($jurusan->isEmpty()) {
                    $defaultJurusan = [
                        ['kode_jurusan' => 'PPLG', 'nama_jurusan' => 'Pengembangan Perangkat Lunak dan Gim', 'kuota' => 40, 'deskripsi' => 'Jurusan yang fokus pada pengembangan software, game, dan aplikasi digital.'],
                        ['kode_jurusan' => 'AKT', 'nama_jurusan' => 'Akuntansi', 'kuota' => 35, 'deskripsi' => 'Jurusan yang mempelajari tentang sistem akuntansi dan keuangan.'],
                        ['kode_jurusan' => 'ANM', 'nama_jurusan' => 'Animasi', 'kuota' => 30, 'deskripsi' => 'Jurusan yang berfokus pada pembuatan animasi 2D dan 3D.'],
                        ['kode_jurusan' => 'DKV', 'nama_jurusan' => 'Desain Komunikasi Visual', 'kuota' => 35, 'deskripsi' => 'Jurusan yang mempelajari desain grafis dan komunikasi visual.'],
                        ['kode_jurusan' => 'BDP', 'nama_jurusan' => 'Badan Digitalisasi Pemasaran', 'kuota' => 40, 'deskripsi' => 'Jurusan yang fokus pada digital marketing dan e-commerce.']
                    ];
                    
                    foreach ($defaultJurusan as $j) {
                        Jurusan::create($j);
                    }
                    
                    $jurusan = Jurusan::all();
                }
            } catch (\Exception $e) {
                // Jika masih error, buat collection dengan data dummy untuk tampilan
                $jurusan = collect([
                    (object)['id' => 1, 'kode_jurusan' => 'PPLG', 'nama_jurusan' => 'Pengembangan Perangkat Lunak dan Gim', 'kuota' => 40],
                    (object)['id' => 2, 'kode_jurusan' => 'AKT', 'nama_jurusan' => 'Akuntansi', 'kuota' => 35],
                    (object)['id' => 3, 'kode_jurusan' => 'ANM', 'nama_jurusan' => 'Animasi', 'kuota' => 30],
                    (object)['id' => 4, 'kode_jurusan' => 'DKV', 'nama_jurusan' => 'Desain Komunikasi Visual', 'kuota' => 35],
                    (object)['id' => 5, 'kode_jurusan' => 'BDP', 'nama_jurusan' => 'Badan Digitalisasi Pemasaran', 'kuota' => 40]
                ]);
            }
            
            return view('pendaftar.welcome', [
                'user' => $user,
                'jurusan' => $jurusan
            ]);
        }

        // Get notifications
        try {
            $notifications = \App\Models\Notification::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            $notifications = collect();
        }

        $data = [
            'user' => $user,
            'pendaftar' => $pendaftar,
            'dataSiswa' => $pendaftar->dataSiswa ?? null,
            'dataOrtu' => $pendaftar->dataOrtu ?? null,
            'asalSekolah' => $pendaftar->asalSekolah ?? null,
            'berkas' => $pendaftar->berkasPendaftar ?? collect(),
            'notifications' => $notifications,
        ];

        return view('pendaftar.dashboard', $data);
    }

    public function showFormPendaftaran()
    {
        return view('pendaftar.daftar', [
            'jurusan' => Jurusan::all()
        ]);
    }

    public function storePendaftaran(Request $request)
    {
        $validated = $request->validate([
            'jurusan_id' => 'required|exists:jurusan,id',
            // Data Siswa
            'nisn' => 'required|string|max:10',
            'nik' => 'required|string|max:16',
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required|string|max:100',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:15',
            // Data Orang Tua
            'nama_ayah' => 'required|string|max:255',
            'nik_ayah' => 'required|string|max:16',
            'pekerjaan_ayah' => 'required|string|max:100',
            'penghasilan_ayah' => 'required|string|max:20',
            'no_hp_ayah' => 'required|string|max:15',
            'nama_ibu' => 'required|string|max:255',
            'nik_ibu' => 'required|string|max:16',
            'pekerjaan_ibu' => 'required|string|max:100',
            'penghasilan_ibu' => 'required|string|max:20',
            'no_hp_ibu' => 'required|string|max:15',
            'alamat_ortu' => 'required|string',
            // Asal Sekolah
            'nama_sekolah' => 'required|string|max:255',
            'npsn' => 'required|string|max:8',
            'alamat_sekolah' => 'required|string',
            'no_ijazah' => 'required|string|max:20',
            'no_skhun' => 'required|string|max:20',
            'nilai_un' => 'required|numeric|min:0|max:100',
            'nilai_rata' => 'required|numeric|min:0|max:100',
            'tahun_lulus' => 'required|string|max:4',
        ]);

        // Buat pendaftar
        $pendaftar = Pendaftar::create([
            'nomor_pendaftaran' => $this->generateNomorPendaftaran(),
            'user_id' => Auth::id(),
            'jurusan_id' => $validated['jurusan_id'],
            'status' => 'SUBMIT',
            'nilai_rata' => $validated['nilai_rata'],
            'latitude' => '-6.9147', // Default ke Bandung
            'longitude' => '107.6098',
        ]);

        // Simpan data siswa
        DataSiswa::create([
            'pendaftar_id' => $pendaftar->id,
            'nisn' => $validated['nisn'],
            'nik' => $validated['nik'],
            'nama_lengkap' => $validated['nama_lengkap'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'tempat_lahir' => $validated['tempat_lahir'],
            'alamat' => $validated['alamat'],
            'no_hp' => $validated['no_hp'],
        ]);

        // Simpan data ortu
        DataOrtu::create([
            'pendaftar_id' => $pendaftar->id,
            'nama_ayah' => $validated['nama_ayah'],
            'nik_ayah' => $validated['nik_ayah'],
            'pekerjaan_ayah' => $validated['pekerjaan_ayah'],
            'penghasilan_ayah' => $validated['penghasilan_ayah'],
            'no_hp_ayah' => $validated['no_hp_ayah'],
            'nama_ibu' => $validated['nama_ibu'],
            'nik_ibu' => $validated['nik_ibu'],
            'pekerjaan_ibu' => $validated['pekerjaan_ibu'],
            'penghasilan_ibu' => $validated['penghasilan_ibu'],
            'no_hp_ibu' => $validated['no_hp_ibu'],
            'alamat' => $validated['alamat_ortu'],
        ]);

        // Simpan asal sekolah
        AsalSekolah::create([
            'pendaftar_id' => $pendaftar->id,
            'nama_sekolah' => $validated['nama_sekolah'],
            'npsn' => $validated['npsn'],
            'alamat_sekolah' => $validated['alamat_sekolah'],
            'no_ijazah' => $validated['no_ijazah'],
            'no_skhun' => $validated['no_skhun'],
            'nilai_un' => $validated['nilai_un'],
            'nilai_rata' => $validated['nilai_rata'],
            'tahun_lulus' => $validated['tahun_lulus'],
        ]);

        return redirect()->route('pendaftar.dashboard')->with('success', 'Pendaftaran berhasil disimpan!');
    }

    public function uploadBerkas(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:IJAZAH,RAPOR,KIP,KKS,AKTA,KK,LAINNYA',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $file = $request->file('file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('berkas', $filename, 'public');

        PendaftarBerkas::create([
            'pendaftar_id' => Auth::user()->pendaftar->id,
            'jenis' => $request->jenis,
            'file_path' => $path,
        ]);

        return response()->json(['success' => true]);
    }

    public function markNotificationsRead()
    {
        try {
            \App\Models\Notification::where('user_id', Auth::id())
                ->where('is_read', false)
                ->update(['is_read' => true]);
                
            return response()->json(['success' => true]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }
    
    public function markNotificationRead($id)
    {
        try {
            \App\Models\Notification::where('id', $id)
                ->where('user_id', Auth::id())
                ->update(['is_read' => true]);
                
            return response()->json(['success' => true]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    private function generateNomorPendaftaran()
    {
        $latest = Pendaftar::orderBy('id', 'desc')->first();
        $number = $latest ? (int)substr($latest->nomor_pendaftaran, 3) + 1 : 1;
        return 'PMB' . str_pad($number, 5, '0', STR_PAD_LEFT);
    }
}