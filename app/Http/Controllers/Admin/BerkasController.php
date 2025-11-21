<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BerkasPendaftar;
use App\Models\Pendaftar;
use Illuminate\Http\Request;

class BerkasController extends Controller
{
    /**
     * Display all documents
     */
    public function index(Request $request)
    {
        $query = BerkasPendaftar::with(['pendaftar.dataSiswa', 'pendaftar.jurusan'])
                                ->orderBy('created_at', 'desc');

        // Filter by verification status
        if ($request->status && $request->status !== 'all') {
            $query->where('status_verifikasi', $request->status);
        }

        // Filter by document type
        if ($request->jenis && $request->jenis !== 'all') {
            $query->where('jenis_berkas', $request->jenis);
        }

        // Search by nomor pendaftaran or nama
        if ($request->search) {
            $query->whereHas('pendaftar', function($q) use ($request) {
                $q->where('nomor_pendaftaran', 'LIKE', '%' . $request->search . '%')
                  ->orWhereHas('dataSiswa', function($q2) use ($request) {
                      $q2->where('nama_lengkap', 'LIKE', '%' . $request->search . '%');
                  });
            });
        }

        $berkas = $query->paginate(20);

        // Get document types for filter
        $jenisBerkas = BerkasPendaftar::distinct('jenis_berkas')->pluck('jenis_berkas');

        // Calculate stats
        $stats = [
            'total_dokumen' => BerkasPendaftar::count(),
            'terverifikasi' => BerkasPendaftar::where('status_verifikasi', 'DITERIMA')->count(),
            'menunggu' => BerkasPendaftar::where('status_verifikasi', 'PENDING')->count(),
            'ditolak' => BerkasPendaftar::where('status_verifikasi', 'DITOLAK')->count(),
        ];

        return view('admin.berkas.index', compact('berkas', 'jenisBerkas', 'stats'));
    }

    /**
     * Show documents for a registrant
     */
    public function showByPendaftar($pendaftarId)
    {
        $pendaftar = Pendaftar::with('berkasPendaftar')->findOrFail($pendaftarId);
        $berkas = $pendaftar->berkasPendaftar;

        return view('admin.berkas.pendaftar', compact('pendaftar', 'berkas'));
    }

    /**
     * Verify single document
     */
    public function verify(Request $request, $id)
    {
        $berkas = BerkasPendaftar::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:DITERIMA,DITOLAK',
            'catatan' => 'nullable|string|max:500',
        ]);

        $berkas->update([
            'status_verifikasi' => $validated['status'],
            'catatan' => $validated['catatan'] ?? null,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        // Check if all documents verified
        $pendaftar = $berkas->pendaftar;
        $allVerified = $pendaftar->berkasPendaftar()
                                 ->where('status_verifikasi', '!=', 'DITERIMA')
                                 ->count() === 0;

        if ($allVerified && $pendaftar->status === 'SUBMIT') {
            $pendaftar->update(['status' => 'ADM_PASS']);
        }

        return back()->with('success', 'Dokumen berhasil diverifikasi');
    }

    /**
     * Verify all documents for a registrant
     */
    public function verifyAll(Request $request, $pendaftarId)
    {
        $pendaftar = Pendaftar::findOrFail($pendaftarId);

        $validated = $request->validate([
            'status' => 'required|in:DITERIMA,DITOLAK',
            'catatan' => 'nullable|string',
        ]);

        $pendaftar->berkasPendaftar()->update([
            'status_verifikasi' => $validated['status'],
            'catatan' => $validated['catatan'] ?? null,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        if ($validated['status'] === 'DITERIMA') {
            $pendaftar->update(['status' => 'ADM_PASS']);
        }

        return back()->with('success', 'Semua dokumen berhasil diverifikasi');
    }

    /**
     * Reject all documents for a registrant
     */
    public function rejectAll(Request $request, $pendaftarId)
    {
        $pendaftar = Pendaftar::findOrFail($pendaftarId);

        $validated = $request->validate([
            'alasan' => 'required|string|max:500',
        ]);

        $pendaftar->berkasPendaftar()->update([
            'status_verifikasi' => 'DITOLAK',
            'catatan' => $validated['alasan'],
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        return back()->with('success', 'Semua dokumen ditolak');
    }

    public function show(BerkasPendaftar $berkas)
    {
        $berkas->load(['pendaftar.dataSiswa', 'pendaftar.jurusan']);
        return view('admin.berkas.show', compact('berkas'));
    }

    public function pending()
    {
        $berkas = BerkasPendaftar::where('status_verifikasi', 'PENDING')
                                ->with(['pendaftar.dataSiswa', 'pendaftar.jurusan'])
                                ->orderBy('created_at', 'asc')
                                ->paginate(20);

        $stats = [
            'total_dokumen' => BerkasPendaftar::count(),
            'terverifikasi' => BerkasPendaftar::where('status_verifikasi', 'DITERIMA')->count(),
            'menunggu' => BerkasPendaftar::where('status_verifikasi', 'PENDING')->count(),
            'ditolak' => BerkasPendaftar::where('status_verifikasi', 'DITOLAK')->count(),
        ];

        return view('admin.berkas.pending', compact('berkas', 'stats'));
    }

    public function verified()
    {
        $berkas = BerkasPendaftar::where('status_verifikasi', 'DITERIMA')
                                ->with(['pendaftar.dataSiswa', 'pendaftar.jurusan'])
                                ->orderBy('created_at', 'desc')
                                ->paginate(20);

        $stats = [
            'total_dokumen' => BerkasPendaftar::count(),
            'terverifikasi' => BerkasPendaftar::where('status_verifikasi', 'DITERIMA')->count(),
            'menunggu' => BerkasPendaftar::where('status_verifikasi', 'PENDING')->count(),
            'ditolak' => BerkasPendaftar::where('status_verifikasi', 'DITOLAK')->count(),
        ];

        return view('admin.berkas.verified', compact('berkas', 'stats'));
    }

    public function rejected()
    {
        $berkas = BerkasPendaftar::where('status_verifikasi', 'DITOLAK')
                                ->with(['pendaftar.dataSiswa', 'pendaftar.jurusan'])
                                ->orderBy('created_at', 'desc')
                                ->paginate(20);

        $stats = [
            'total_dokumen' => BerkasPendaftar::count(),
            'terverifikasi' => BerkasPendaftar::where('status_verifikasi', 'DITERIMA')->count(),
            'menunggu' => BerkasPendaftar::where('status_verifikasi', 'PENDING')->count(),
            'ditolak' => BerkasPendaftar::where('status_verifikasi', 'DITOLAK')->count(),
        ];

        return view('admin.berkas.rejected', compact('berkas', 'stats'));
    }

    public function download(BerkasPendaftar $berkas)
    {
        if (!\Illuminate\Support\Facades\Storage::disk('public')->exists($berkas->path_file)) {
            abort(404, 'File not found');
        }

        return response()->download(
            storage_path('app/public/' . $berkas->path_file),
            $berkas->nama_file
        );
    }

    public function deleteFile(BerkasPendaftar $berkas)
    {
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($berkas->path_file)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($berkas->path_file);
        }

        $berkas->delete();

        return back()->with('success', 'File berhasil dihapus');
    }

    public function reject(Request $request, BerkasPendaftar $berkas)
    {
        $request->validate(['catatan' => 'required|string']);

        $berkas->update([
            'status_verifikasi' => 'DITOLAK',
            'catatan' => $request->catatan,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        return back()->with('success', 'Dokumen berhasil ditolak');
    }

    public function exportExcel()
    {
        $berkas = BerkasPendaftar::with(['pendaftar.dataSiswa', 'pendaftar.jurusan'])
                                ->orderBy('created_at', 'desc')
                                ->get();

        $filename = 'berkas_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ];

        $callback = function() use ($berkas) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No. Pendaftaran', 'Nama', 'Jenis Berkas', 'Status', 'Tgl Upload']);

            foreach ($berkas as $b) {
                fputcsv($file, [
                    $b->pendaftar->nomor_pendaftaran,
                    $b->pendaftar->dataSiswa->nama_lengkap ?? '-',
                    $b->jenis_berkas,
                    $b->status_verifikasi,
                    $b->created_at->format('d-m-Y H:i')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

