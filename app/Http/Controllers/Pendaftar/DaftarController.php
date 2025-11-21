<?php

namespace App\Http\Controllers\Pendaftar;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use App\Models\DataSiswa;
use App\Models\DataOrtu;
use App\Models\AsalSekolah;
use App\Models\BerkasPendaftar;
use App\Models\Jurusan;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use App\Models\User;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class DaftarController extends Controller
{
    public function index()
    {
        $existingPendaftar = Pendaftar::where('user_id', Auth::id())->first();
        
        if($existingPendaftar) {
            if ($existingPendaftar->status == 'ADM_REJECT') {
                $jurusan = Jurusan::all();
                $kabupaten = Kabupaten::all();
                return view('pendaftar.daftar', compact('jurusan', 'kabupaten'))
                    ->with('warning', 'Pendaftaran sebelumnya ditolak. Silakan daftar ulang dengan data yang benar.');
            }
            
            return redirect()->route('pendaftar.dashboard')
                ->with('info', 'Anda sudah terdaftar. Silakan cek status pendaftaran Anda.');
        }

        $jurusan = Jurusan::all();
        $kabupaten = Kabupaten::all();
        
        return view('pendaftar.daftar', compact('jurusan', 'kabupaten'));
    }

    public function getKecamatan($kabupatenId)
    {
        $kecamatan = Kecamatan::where('kabupaten_id', $kabupatenId)->get();
        return response()->json($kecamatan);
    }

    public function getKelurahan($kecamatanId)
    {
        $kelurahan = Kelurahan::where('kecamatan_id', $kecamatanId)->get();
        return response()->json($kelurahan);
    }

    public function store(Request $request)
    {
        \Log::info('Form submission started', ['user_id' => Auth::id()]);
        
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'required|string|min:16|max:16',
            'nisn' => 'required|string|min:10|max:10', 
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string',
            'kabupaten_id' => 'required|exists:kabupaten,id',
            'kecamatan_id' => 'required|exists:kecamatan,id',
            'kelurahan_id' => 'required|exists:kelurahan,id',
            'nomor_hp' => 'required|string|max:15',
            'jurusan_id' => 'required|exists:jurusan,id',
            
            'nama_sekolah' => 'required|string|max:255',
            'npsn' => 'required|string|max:8',
            'alamat_sekolah' => 'required|string',
            'status_sekolah' => 'required|in:NEGERI,SWASTA',
            'nilai_un' => 'required|numeric|min:0|max:100',
            'nilai_rata' => 'required|numeric|min:0|max:100',
            'tahun_lulus' => 'required|digits:4',
            'no_skhun' => 'required|string|max:255',
            
            'nama_ayah' => 'required|string|max:255',
            'pekerjaan_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'pekerjaan_ibu' => 'required|string|max:255',
            'no_telepon_ortu' => 'required|string|max:15',
            
            'pas_foto' => 'required|file|max:5120',
            'akta_kelahiran' => 'required|file|max:5120',
            'ktp_ortu' => 'required|file|max:5120',
            'kartu_keluarga' => 'required|file|max:5120',
            'ijazah' => 'required|file|max:5120',
            'skhun' => 'required|file|max:5120',
            'sertifikat_prestasi' => 'nullable|file|max:5120',
        ]);

        try {
            DB::beginTransaction();

            $existingPendaftar = Pendaftar::where('user_id', Auth::id())->first();
            
            if ($existingPendaftar && $existingPendaftar->status == 'ADM_REJECT') {
                $pendaftar = $existingPendaftar;
                $pendaftar->update([
                    'jurusan_id' => $validated['jurusan_id'],
                    'status' => 'SUBMIT',
                    'tanggal_submit' => now(),
                    'verified_by' => null,
                    'verified_at' => null,
                    'keterangan_verifikasi' => null,
                ]);
                $nomorPendaftaran = $pendaftar->nomor_pendaftaran;
                
                $pendaftar->dataSiswa()->delete();
                $pendaftar->asalSekolah()->delete();
                $pendaftar->dataOrtu()->delete();
                $pendaftar->berkasPendaftar()->delete();
            } else {
                $nomorPendaftaran = $this->generateNomorPendaftaran();

                $pendaftar = Pendaftar::create([
                    'user_id' => Auth::id(),
                    'nomor_pendaftaran' => $nomorPendaftaran,
                    'jurusan_id' => $validated['jurusan_id'],
                    'status' => 'SUBMIT',
                    'tanggal_submit' => now(),
                ]);
            }

            DataSiswa::create([
                'pendaftar_id' => $pendaftar->id,
                'nama_lengkap' => $validated['nama_lengkap'],
                'nik' => $validated['nik'],
                'nisn' => $validated['nisn'],
                'tempat_lahir' => $validated['tempat_lahir'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'alamat' => $validated['alamat'],
                'kabupaten_id' => $validated['kabupaten_id'],
                'kecamatan_id' => $validated['kecamatan_id'],
                'kelurahan_id' => $validated['kelurahan_id'],
                'nomor_hp' => $validated['nomor_hp'],
            ]);

            AsalSekolah::create([
                'pendaftar_id' => $pendaftar->id,
                'nama_sekolah' => $validated['nama_sekolah'],
                'npsn' => $validated['npsn'],
                'alamat_sekolah' => $validated['alamat_sekolah'],
                'status_sekolah' => $validated['status_sekolah'],
                'nilai_un' => $validated['nilai_un'],
                'nilai_rata' => $validated['nilai_rata'],
                'tahun_lulus' => $validated['tahun_lulus'],
                'no_skhun' => $validated['no_skhun'],
                'no_ijazah' => '-',
                'no_peserta_ujian' => null,
            ]);

            DataOrtu::create([
                'pendaftar_id' => $pendaftar->id,
                'nama_ayah' => $validated['nama_ayah'],
                'nik_ayah' => null,
                'pekerjaan_ayah' => $validated['pekerjaan_ayah'],
                'penghasilan_ayah' => null,
                'no_hp_ayah' => $validated['no_telepon_ortu'],
                'nama_ibu' => $validated['nama_ibu'],
                'nik_ibu' => null,
                'pekerjaan_ibu' => $validated['pekerjaan_ibu'],
                'penghasilan_ibu' => null,
                'no_hp_ibu' => $validated['no_telepon_ortu'],
                'alamat' => $validated['alamat'],
            ]);

            $fileTypes = [
                'pas_foto' => 'Pas Foto 3x4',
                'akta_kelahiran' => 'Akta Kelahiran',
                'ktp_ortu' => 'KTP Orang Tua',
                'kartu_keluarga' => 'Kartu Keluarga',
                'ijazah' => 'Ijazah',
                'skhun' => 'SKHUN',
                'sertifikat_prestasi' => 'Sertifikat Prestasi'
            ];

            foreach ($fileTypes as $fieldName => $displayName) {
                if ($request->hasFile($fieldName)) {
                    $file = $request->file($fieldName);
                    $fileName = time() . '_' . $fieldName . '_' . $file->getClientOriginalName();
                    $filePath = $file->storeAs('berkas_pendaftar', $fileName, 'public');

                    BerkasPendaftar::create([
                        'pendaftar_id' => $pendaftar->id,
                        'jenis_berkas' => $displayName,
                        'nama_file' => $fileName,
                        'file_path' => $filePath,
                        'ukuran_file' => $file->getSize(),
                        'status_verifikasi' => 'PENDING',
                    ]);
                }
            }

            LogAktivitas::create([
                'user_id' => Auth::id(),
                'action' => 'pendaftaran_submit',
                'target_type' => 'App\Models\Pendaftar',
                'target_id' => $pendaftar->id,
                'data_baru' => [
                    'nomor_pendaftaran' => $nomorPendaftaran,
                    'jurusan_id' => $validated['jurusan_id'],
                    'status' => 'SUBMIT'
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            DB::commit();
            
            \Log::info('Form submission successful', ['pendaftar_id' => $pendaftar->id]);

            return redirect('/pendaftar/dashboard')
                ->with('success', 'Pendaftaran berhasil dikirim! Nomor pendaftaran Anda: ' . $nomorPendaftaran);

        } catch (\Exception $e) {
            DB::rollback();
            
            \Log::error('Form submission failed', ['error' => $e->getMessage()]);
            
            return back()->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    private function generateNomorPendaftaran()
    {
        $year = date('Y');
        $month = date('m');
        
        $lastPendaftar = Pendaftar::whereYear('created_at', $year)
                                ->whereMonth('created_at', $month)
                                ->orderBy('id', 'desc')
                                ->first();
        
        $lastNumber = $lastPendaftar ? 
            (int) substr($lastPendaftar->nomor_pendaftaran, -4) : 0;
        
        $newNumber = $lastNumber + 1;
        
        return $year . $month . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    public function checkStatus($nomorPendaftaran)
    {
        $pendaftar = Pendaftar::where('nomor_pendaftaran', $nomorPendaftaran)
                             ->with(['jurusan', 'dataSiswa'])
                             ->first();

        if (!$pendaftar) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor pendaftaran tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'nomor_pendaftaran' => $pendaftar->nomor_pendaftaran,
                'nama' => $pendaftar->dataSiswa->nama_lengkap ?? '-',
                'jurusan' => $pendaftar->jurusan->nama_jurusan ?? '-',
                'status' => $pendaftar->status,
                'status_text' => $pendaftar->statusBadge['text'] ?? $pendaftar->status,
                'tanggal_submit' => $pendaftar->tanggal_submit?->format('d F Y'),
                'tanggal_verifikasi' => $pendaftar->tanggal_verifikasi?->format('d F Y'),
            ]
        ]);
    }
}
