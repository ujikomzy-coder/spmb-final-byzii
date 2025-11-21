<?php

namespace App\Http\Controllers\Verifikator;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Pendaftar\PembayaranController;
use App\Models\Pendaftar;
use App\Models\BerkasPendaftar;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Pendaftar::count(),
            'pending' => Pendaftar::where('status', 'SUBMIT')->count(),
            'verified' => Pendaftar::where('status', 'ADM_APPROVE')->count(),
            'rejected' => Pendaftar::where('status', 'ADM_REJECT')->count(),
        ];

        return view('verifikator.dashboard', compact('stats'));
    }

    public function pendaftar(Request $request)
    {
        $query = Pendaftar::with(['dataSiswa', 'jurusan', 'berkasPendaftar'])
                          ->orderBy('created_at', 'desc');

        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $pendaftars = $query->paginate(15);
        
        $stats = [
            'total' => Pendaftar::count(),
            'pending' => Pendaftar::where('status', 'SUBMIT')->count(),
            'verified' => Pendaftar::where('status', 'ADM_APPROVE')->count(),
            'rejected' => Pendaftar::where('status', 'ADM_REJECT')->count(),
        ];

        return view('verifikator.pendaftar.index', compact('pendaftars', 'stats'));
    }

    public function show($id)
    {
        $pendaftar = Pendaftar::with(['dataSiswa', 'jurusan', 'berkasPendaftar', 'user'])
                              ->findOrFail($id);

        return view('verifikator.pendaftar.show', compact('pendaftar'));
    }

    public function verify(Request $request, $id)
    {
        $pendaftar = Pendaftar::findOrFail($id);
        
        $request->validate([
            'keterangan' => 'nullable|string|max:500'
        ]);

        $pendaftar->update([
            'status' => 'ADM_APPROVE',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
            'keterangan_verifikasi' => $request->keterangan ?? 'Data pendaftaran telah diverifikasi'
        ]);

        Notifikasi::create([
            'user_id' => $pendaftar->user_id,
            'tipe_notifikasi' => 'SUCCESS',
            'judul' => 'Pendaftaran Diverifikasi',
            'pesan' => 'Selamat! Data pendaftaran Anda telah diverifikasi. Silakan lanjutkan ke tahap pembayaran.',
            'status_baca' => 'BELUM_DIBACA',
            'tanggal_kirim' => now()
        ]);

        return back()->with('success', 'Pendaftaran berhasil diverifikasi');
    }

    public function reject(Request $request, $id)
    {
        $pendaftar = Pendaftar::findOrFail($id);
        
        $request->validate([
            'alasan' => 'required|string|max:500'
        ]);

        $pendaftar->update([
            'status' => 'ADM_REJECT',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
            'keterangan_verifikasi' => $request->alasan
        ]);

        Notifikasi::create([
            'user_id' => $pendaftar->user_id,
            'tipe_notifikasi' => 'WARNING',
            'judul' => 'Pendaftaran Ditolak',
            'pesan' => 'Pendaftaran Anda ditolak. Alasan: ' . $request->alasan . '. Silakan perbaiki data dan daftar ulang.',
            'status_baca' => 'BELUM_DIBACA',
            'tanggal_kirim' => now()
        ]);

        return back()->with('success', 'Pendaftaran berhasil ditolak');
    }

    public function verifyBerkas(Request $request, $id)
    {
        $berkas = BerkasPendaftar::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:DITERIMA,DITOLAK',
            'keterangan' => 'nullable|string|max:500'
        ]);

        $berkas->update([
            'status_verifikasi' => $request->status,
            'catatan' => $request->keterangan,
            'verified_by' => Auth::id(),
            'verified_at' => now()
        ]);

        $statusText = $request->status === 'DITERIMA' ? 'diverifikasi' : 'ditolak';
        
        return back()->with('success', "Berkas {$berkas->jenis_berkas} berhasil {$statusText}");
    }
    
    public function dataSiswa()
    {
        $siswa = Pendaftar::with(['dataSiswa', 'jurusan', 'pembayaran'])
                          ->where('status', 'LULUS')
                          ->orderBy('created_at', 'desc')
                          ->paginate(20);
        
        $stats = [
            'total_siswa' => Pendaftar::where('status', 'LULUS')->count(),
            'laki_laki' => Pendaftar::where('status', 'LULUS')
                                   ->whereHas('dataSiswa', function($q) {
                                       $q->where('jenis_kelamin', 'L');
                                   })->count(),
            'perempuan' => Pendaftar::where('status', 'LULUS')
                                   ->whereHas('dataSiswa', function($q) {
                                       $q->where('jenis_kelamin', 'P');
                                   })->count(),
        ];
        
        return view('verifikator.siswa.index', compact('siswa', 'stats'));
    }
}