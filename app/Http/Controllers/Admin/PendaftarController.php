<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use App\Models\DataSiswa;
use App\Models\DataOrtu;
use App\Models\AsalSekolah;
use App\Models\BerkasPendaftar;
use App\Models\Pembayaran;
use App\Models\Jurusan;
use App\Models\RiwayatStatus;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PendaftarController extends Controller
{
    /**
     * Display verification page
     */
    public function verification()
    {
        $pendaftars = Pendaftar::where('status', 'SUBMIT')
                               ->with(['dataSiswa', 'berkasPendaftar'])
                               ->orderBy('created_at', 'desc')
                               ->get();

        $totalCount = Pendaftar::count();
        $pendingCount = Pendaftar::where('status', 'SUBMIT')->count();
        $approvedCount = Pendaftar::where('status', 'ADM_APPROVE')->orWhere('status', 'ADM_PASS')->count();
        $rejectedCount = Pendaftar::where('status', 'ADM_REJECT')->count();

        return view('admin.pendaftar.verification', compact(
            'pendaftars',
            'totalCount',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }



    /**
     * Show detail of a specific registrant
     */
    public function show($id)
    {
        $pendaftar = Pendaftar::with([
            'user',
            'jurusan',
            'dataSiswa',
            'dataOrtu',
            'asalSekolah',
            'berkasPendaftar',
            'pembayaran',
            'riwayatStatus'
        ])->findOrFail($id);

        return view('admin.pendaftar.show', compact('pendaftar'));
    }

    /**
     * Show edit form for registrant
     */
    public function edit($id)
    {
        $pendaftar = Pendaftar::with(['dataSiswa', 'dataOrtu', 'asalSekolah'])->findOrFail($id);
        $jurusans = Jurusan::all();

        return view('admin.pendaftar.edit', compact('pendaftar', 'jurusans'));
    }

    /**
     * Update registrant data
     */
    public function update(Request $request, $id)
    {
        $pendaftar = Pendaftar::findOrFail($id);

        $validated = $request->validate([
            'jurusan_id' => 'required',
            'status' => 'required|in:SUBMIT,ADM_APPROVE,ADM_REJECT,PAYMENT_PENDING,ADM_APPROVE,ACCEPTED,REJECTED,LULUS,TIDAK_LULUS',
            'catatan_penolakan' => 'nullable|string',
            'nilai_rata' => 'nullable|numeric|min:0|max:100',
        ]);

        $oldStatus = $pendaftar->status;
        $pendaftar->update($validated);

        // Create status history
        if ($oldStatus !== $pendaftar->status) {
            RiwayatStatus::create([
                'pendaftar_id' => $pendaftar->id,
                'status_lama' => $oldStatus,
                'status_baru' => $pendaftar->status,
                'keterangan' => $request->keterangan ?? '',
                'admin_id' => Auth::id(),
            ]);

            // Send notification
            Notifikasi::create([
                'user_id' => $pendaftar->user_id,
                'tipe_notifikasi' => 'STATUS_CHANGED',
                'pesan' => "Status pendaftaran Anda berubah menjadi: {$pendaftar->status}",
                'status_baca' => 'BELUM_DIBACA',
                'tanggal_kirim' => now()
            ]);
        }

        return redirect()->route('admin.pendaftar.show', $pendaftar->id)
                        ->with('success', 'Data pendaftar berhasil diperbarui');
    }

    /**
     * Approve registration (admin verification)
     */
    public function approve(Request $request, $id)
    {
        $pendaftar = Pendaftar::findOrFail($id);

        $validated = $request->validate([
            'catatan' => 'nullable|string',
        ]);

        $oldStatus = $pendaftar->status;
        $pendaftar->update([
            'status' => 'ADM_APPROVE',
            'tanggal_verifikasi' => now(),
        ]);

        // Log status change
        RiwayatStatus::create([
            'pendaftar_id' => $pendaftar->id,
            'status_lama' => $oldStatus,
            'status_baru' => 'ADM_APPROVE',
            'keterangan' => $validated['catatan'] ?? 'Disetujui oleh admin',
            'admin_id' => Auth::id(),
        ]);

        // Send notification
        Notifikasi::create([
            'user_id' => $pendaftar->user_id,
            'tipe_notifikasi' => 'APPROVAL',
            'pesan' => 'Pendaftaran Anda telah lolos verifikasi administrasi. Silakan lakukan pembayaran.',
            'status_baca' => 'BELUM_DIBACA',
            'tanggal_kirim' => now()
        ]);

        // Update payment status if needed
        $pembayaran = $pendaftar->pembayaran()->first();
        if (!$pembayaran) {
            Pembayaran::create([
                'pendaftar_id' => $pendaftar->id,
                'kode_invoice' => Pembayaran::generateUniqueInvoice(),
                'metode_pembayaran' => 'BANK_TRANSFER',
                'jumlah_bayar' => 500000, // Default amount
                'status_pembayaran' => 'PENDING',
                'tanggal_expired' => now()->addDays(7),
                'keterangan' => 'Invoice otomatis dibuat setelah persetujuan admin'
            ]);
        }

        return back()->with('success', 'Pendaftar berhasil disetujui');
    }

    /**
     * Reject registration
     */
    public function reject(Request $request, $id)
    {
        $pendaftar = Pendaftar::findOrFail($id);

        $validated = $request->validate([
            'alasan' => 'required|string|max:500',
        ]);

        $oldStatus = $pendaftar->status;
        $pendaftar->update([
            'status' => 'ADM_REJECT',
            'catatan_penolakan' => $validated['alasan'],
            'tanggal_verifikasi' => now(),
        ]);

        // Log status change
        RiwayatStatus::create([
            'pendaftar_id' => $pendaftar->id,
            'status_lama' => $oldStatus,
            'status_baru' => 'ADM_REJECT',
            'keterangan' => $validated['alasan'],
            'admin_id' => Auth::id(),
        ]);

        // Send notification
        Notifikasi::create([
            'user_id' => $pendaftar->user_id,
            'tipe_notifikasi' => 'REJECTION',
            'pesan' => 'Pendaftaran Anda ditolak. Alasan: ' . $validated['alasan'],
            'status_baca' => 'BELUM_DIBACA',
            'tanggal_kirim' => now()
        ]);

        return back()->with('success', 'Pendaftar berhasil ditolak');
    }

    /**
     * Verify documents
     */
    public function verifyDocuments(Request $request, $id)
    {
        $pendaftar = Pendaftar::findOrFail($id);

        $validated = $request->validate([
            'berkas_ids.*' => 'required|exists:berkas_pendaftar,id',
            'status.*' => 'required|in:VERIFIED,REJECTED',
            'catatan.*' => 'nullable|string',
        ]);

        foreach ($request->berkas_ids as $key => $berkas_id) {
            BerkasPendaftar::findOrFail($berkas_id)->update([
                'status_verifikasi' => $request->status[$key],
                'catatan' => $request->catatan[$key] ?? null,
            ]);
        }

        return back()->with('success', 'Dokumen berhasil diverifikasi');
    }

    /**
     * Delete registrant
     */
    public function destroy($id)
    {
        $pendaftar = Pendaftar::findOrFail($id);
        $pendaftar->delete();

        return redirect()->route('admin.pendaftar.index')
                        ->with('success', 'Pendaftar berhasil dihapus');
    }

    public function index(Request $request)
    {
        $query = Pendaftar::with(['user', 'jurusan', 'dataSiswa', 'pembayaran', 'berkasPendaftar'])
                          ->orderBy('created_at', 'desc');

        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->jurusan && $request->jurusan !== 'all') {
            $query->where('jurusan_id', $request->jurusan);
        }

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('nomor_pendaftaran', 'LIKE', '%' . $request->search . '%')
                  ->orWhereHas('dataSiswa', function($q2) use ($request) {
                      $q2->where('nama_lengkap', 'LIKE', '%' . $request->search . '%');
                  });
            });
        }

        if ($request->dari_tanggal && $request->sampai_tanggal) {
            $query->whereBetween('tanggal_submit', [
                $request->dari_tanggal . ' 00:00:00',
                $request->sampai_tanggal . ' 23:59:59'
            ]);
        }

        $pendaftars = $query->paginate(15);
        $jurusans = Jurusan::all();
        $stats = [
            'total' => Pendaftar::count(),
            'submit' => Pendaftar::where('status', 'SUBMIT')->count(),
            'approved' => Pendaftar::where('status', 'ADM_APPROVE')->count(),
            'ADM_APPROVE' => Pendaftar::where('status', 'ADM_APPROVE')->count(),
            'paid' => Pendaftar::where('status', 'PAID')->count(),
            'lulus' => Pendaftar::where('status', 'LULUS')->count(),
            'accepted' => Pendaftar::where('status', 'LULUS')->count(),
            'tidak_lulus' => Pendaftar::where('status', 'TIDAK_LULUS')->count(),
            'rejected' => Pendaftar::where('status', 'ADM_REJECT')->count(),
        ];

        return view('admin.pendaftar.index', compact('pendaftars', 'jurusans', 'stats'));
    }

    public function sendNotification(Request $request, Pendaftar $pendaftar)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'pesan' => 'required|string',
        ]);

        try {
            Notifikasi::create([
                'user_id' => $pendaftar->user_id,
                'pendaftar_id' => $pendaftar->id,
                'tipe_notifikasi' => 'INFO',
                'judul' => $request->judul,
                'pesan' => $request->pesan,
            ]);

            return back()->with('success', 'Notifikasi berhasil dikirim');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function exportExcel(Request $request)
    {
        $query = Pendaftar::with('dataSiswa', 'jurusan')->orderBy('created_at', 'desc');

        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $pendaftars = $query->get();

        $filename = 'pendaftar_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ];

        $callback = function() use ($pendaftars) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No. Pendaftaran', 'Nama', 'Jurusan', 'Status', 'Tgl Submit', 'Nilai Rata']);

            foreach ($pendaftars as $pendaftar) {
                fputcsv($file, [
                    $pendaftar->nomor_pendaftaran,
                    $pendaftar->dataSiswa->nama_lengkap ?? '-',
                    $pendaftar->jurusan->nama_jurusan ?? '-',
                    $pendaftar->status,
                    $pendaftar->tanggal_submit->format('d-m-Y'),
                    $pendaftar->nilai_rata
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        return response()->json(['message' => 'PDF export belum diimplementasikan']);
    }

    public function batchApprove(Request $request)
    {
        $request->validate(['pendaftar_ids' => 'required|array']);

        try {
            $count = 0;
            foreach ($request->pendaftar_ids as $id) {
                $pendaftar = Pendaftar::find($id);
                if ($pendaftar && $pendaftar->status === 'SUBMIT') {
                    $pendaftar->update(['status' => 'ADM_APPROVE']);
                    $count++;
                }
            }

            return back()->with('success', "$count pendaftar berhasil disetujui");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function batchReject(Request $request)
    {
        $request->validate(['pendaftar_ids' => 'required|array']);

        try {
            $count = 0;
            foreach ($request->pendaftar_ids as $id) {
                $pendaftar = Pendaftar::find($id);
                if ($pendaftar && $pendaftar->status === 'SUBMIT') {
                    $pendaftar->update(['status' => 'ADM_REJECT']);
                    $count++;
                }
            }

            return back()->with('success', "$count pendaftar berhasil ditolak");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }
}

