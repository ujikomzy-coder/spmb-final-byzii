<?php

namespace App\Http\Controllers\Pendaftar;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use App\Models\Pembayaran;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $pendaftar = Pendaftar::where('user_id', $user->id)->first();
        
        if (!$pendaftar) {
            return redirect()->route('pendaftar.daftar')
                ->with('error', 'Anda belum melakukan pendaftaran.');
        }

        if ($pendaftar->status !== 'ADM_APPROVE') {
            return redirect()->route('pendaftar.dashboard')
                ->with('error', 'Pendaftaran Anda belum diverifikasi admin.');
        }

        // Get or create pembayaran record
        $pembayaran = $pendaftar->pembayaran()->first();
        if (!$pembayaran) {
            $pembayaran = Pembayaran::create([
                'pendaftar_id' => $pendaftar->id,
                'kode_invoice' => Pembayaran::generateUniqueInvoice(),
                'metode_pembayaran' => 'BANK_TRANSFER',
                'jumlah_bayar' => 1000000, // Total biaya
                'status_pembayaran' => 'PENDING',
                'tanggal_expired' => now()->addDays(7),
                'keterangan' => 'Pembayaran biaya pendaftaran'
            ]);
        }

        return view('pendaftar.pembayaran', compact('pendaftar', 'pembayaran'));
    }

    public function uploadBukti(Request $request)
    {
        // Validation rules - file is optional for CASH payment
        $rules = [
            'metode_pembayaran' => 'required|in:BANK_TRANSFER,E_WALLET,CASH'
        ];
        
        if ($request->metode_pembayaran !== 'CASH') {
            $rules['bukti_pembayaran'] = 'required|file|mimes:jpg,jpeg,png,pdf|max:5120';
        }
        
        $request->validate($rules);

        $user = Auth::user();
        $pendaftar = Pendaftar::where('user_id', $user->id)->first();
        $pembayaran = $pendaftar->pembayaran()->first();

        if (!$pembayaran) {
            return back()->with('error', 'Data pembayaran tidak ditemukan.');
        }

        $filePath = null;
        
        // Upload file only if provided (not for CASH)
        if ($request->hasFile('bukti_pembayaran')) {
            $file = $request->file('bukti_pembayaran');
            $fileName = time() . '_bukti_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('bukti_pembayaran', $fileName, 'public');
        }

        // Update pembayaran
        $updateData = [
            'metode_pembayaran' => $request->metode_pembayaran,
            'tanggal_bayar' => now(),
            'status_pembayaran' => 'MENUNGGU_VERIFIKASI'
        ];
        
        if ($filePath) {
            $updateData['bukti_pembayaran'] = $filePath;
        }
        
        // Add note for cash payment
        if ($request->metode_pembayaran === 'CASH') {
            $updateData['keterangan'] = 'Pembayaran tunai - Menunggu konfirmasi dari sekolah';
        }
        
        $pembayaran->update($updateData);

        // Send notification to admin
        $adminUsers = \App\Models\User::where('role', 'admin')->get();
        $notifMessage = $request->metode_pembayaran === 'CASH' 
            ? "Pendaftar {$user->name} ({$pendaftar->nomor_pendaftaran}) akan melakukan pembayaran tunai di sekolah."
            : "Bukti pembayaran dari {$user->name} ({$pendaftar->nomor_pendaftaran}) telah diupload.";
        
        foreach ($adminUsers as $admin) {
            Notifikasi::create([
                'user_id' => $admin->id,
                'tipe_notifikasi' => 'PAYMENT',
                'judul' => $request->metode_pembayaran === 'CASH' ? 'Pembayaran Tunai Baru' : 'Bukti Pembayaran Baru',
                'pesan' => $notifMessage,
                'data' => ['pembayaran_id' => $pembayaran->id],
                'status_baca' => 'BELUM_DIBACA',
                'tanggal_kirim' => now()
            ]);
        }

        $successMessage = $request->metode_pembayaran === 'CASH'
            ? 'Konfirmasi pembayaran tunai berhasil. Silakan datang ke sekolah untuk melakukan pembayaran.'
            : 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.';
        
        return back()->with('success', $successMessage);
    }
}