<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pendaftar;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $query = Pembayaran::with(['pendaftar.dataSiswa', 'pendaftar.jurusan'])
                          ->orderBy('created_at', 'desc');

        if ($request->status && $request->status !== 'all') {
            $query->where('status_pembayaran', $request->status);
        }

        $pembayarans = $query->paginate(15);
        
        $stats = [
            'total' => Pembayaran::count(),
            'pending' => Pembayaran::where('status_pembayaran', 'PENDING')->count(),
            'menunggu' => Pembayaran::where('status_pembayaran', 'MENUNGGU_VERIFIKASI')->count(),
            'verified' => Pembayaran::where('status_pembayaran', 'VERIFIED')->count(),
            'rejected' => Pembayaran::where('status_pembayaran', 'REJECTED')->count(),
        ];

        return view('admin.pembayaran.index', compact('pembayarans', 'stats'));
    }

    public function show($id)
    {
        $pembayaran = Pembayaran::with(['pendaftar.dataSiswa', 'pendaftar.jurusan', 'verifiedBy'])
                               ->findOrFail($id);

        return view('admin.pembayaran.show', compact('pembayaran'));
    }

    public function verify(Request $request, $id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        
        $request->validate([
            'keterangan' => 'nullable|string|max:500'
        ]);

        $pembayaran->update([
            'status_pembayaran' => 'VERIFIED',
            'tanggal_verifikasi' => now(),
            'verified_by' => Auth::id(),
            'keterangan' => $request->keterangan ?? 'Pembayaran diverifikasi oleh admin'
        ]);

        // Update pendaftar status
        $pembayaran->pendaftar->update([
            'status' => 'PAID'
        ]);

        // Send notification to user
        Notifikasi::create([
            'user_id' => $pembayaran->pendaftar->user_id,
            'tipe_notifikasi' => 'SUCCESS',
            'judul' => 'Pembayaran Diverifikasi',
            'pesan' => 'Pembayaran Anda telah diverifikasi. Selamat! Anda telah resmi menjadi siswa SMK Bakti Nusantara 666.',
            'status_baca' => 'BELUM_DIBACA',
            'tanggal_kirim' => now()
        ]);

        return back()->with('success', 'Pembayaran berhasil diverifikasi');
    }

    public function reject(Request $request, $id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        
        $request->validate([
            'alasan' => 'required|string|max:500'
        ]);

        $pembayaran->update([
            'status_pembayaran' => 'REJECTED',
            'tanggal_verifikasi' => now(),
            'verified_by' => Auth::id(),
            'keterangan' => $request->alasan
        ]);

        // Send notification to user
        Notifikasi::create([
            'user_id' => $pembayaran->pendaftar->user_id,
            'tipe_notifikasi' => 'WARNING',
            'judul' => 'Pembayaran Ditolak',
            'pesan' => 'Pembayaran Anda ditolak. Alasan: ' . $request->alasan . '. Silakan upload ulang bukti pembayaran yang valid.',
            'status_baca' => 'BELUM_DIBACA',
            'tanggal_kirim' => now()
        ]);

        return back()->with('success', 'Pembayaran berhasil ditolak');
    }
}