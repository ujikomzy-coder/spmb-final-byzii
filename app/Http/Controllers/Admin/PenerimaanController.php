<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenerimaanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pendaftar::with(['dataSiswa', 'jurusan', 'pembayaran'])
                          ->where('status', 'PAID')
                          ->orderBy('created_at', 'desc');

        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $pendaftars = $query->paginate(15);
        
        $stats = [
            'total' => Pendaftar::where('status', 'PAID')->count(),
            'lulus' => Pendaftar::where('status', 'LULUS')->count(),
            'tidak_lulus' => Pendaftar::where('status', 'TIDAK_LULUS')->count(),
        ];

        return view('admin.penerimaan.index', compact('pendaftars', 'stats'));
    }

    public function terima(Request $request, $id)
    {
        $pendaftar = Pendaftar::findOrFail($id);
        
        $request->validate([
            'keterangan' => 'nullable|string|max:500'
        ]);

        $pendaftar->update([
            'status' => 'LULUS',
            'keterangan_penerimaan' => $request->keterangan ?? 'Selamat! Anda diterima sebagai siswa baru SMK Bakti Nusantara 666.'
        ]);

        Notifikasi::create([
            'user_id' => $pendaftar->user_id,
            'tipe_notifikasi' => 'SUCCESS',
            'judul' => 'Selamat! Anda Diterima',
            'pesan' => 'Selamat! Anda telah diterima sebagai siswa baru SMK Bakti Nusantara 666. Silakan tunggu informasi selanjutnya.',
            'status_baca' => 'BELUM_DIBACA',
            'tanggal_kirim' => now()
        ]);

        return back()->with('success', 'Pendaftar berhasil diterima sebagai siswa baru');
    }
}