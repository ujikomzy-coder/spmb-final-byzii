<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use App\Models\Pembayaran;
use App\Models\BerkasPendaftar;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Get comprehensive statistics
        $stats = [
            'total_pendaftar' => Pendaftar::count(),
            'pending_verifikasi' => Pendaftar::where('status', 'SUBMIT')->count(),
            'sudah_disetujui' => Pendaftar::where('status', 'ADM_APPROVE')->count(),
            'menunggu_pembayaran' => Pendaftar::where('status', 'PAYMENT_PENDING')->count(),
            'sudah_bayar' => Pendaftar::where('status', 'PAID')->count(),
            'diterima' => Pendaftar::where('status', 'LULUS')->count(),
            'ditolak' => Pendaftar::where('status', 'TIDAK_LULUS')->count(),
        ];

        // Get registrant data by status
        $pendaftarByStatus = [
            'SUBMIT' => Pendaftar::where('status', 'SUBMIT')->count(),
            'ADM_APPROVE' => Pendaftar::where('status', 'ADM_APPROVE')->count(),
            'PAID' => Pendaftar::where('status', 'PAID')->count(),
            'LULUS' => Pendaftar::where('status', 'LULUS')->count(),
            'TIDAK_LULUS' => Pendaftar::where('status', 'TIDAK_LULUS')->count(),
        ];

        // Get registrant per jurusan
        $pendaftarPerJurusan = Jurusan::withCount('pendaftar')->get();

        // Get payment statistics
        $paymentStats = [
            'total_terbayar' => Pembayaran::where('status_pembayaran', 'PAID')->sum('jumlah_bayar'),
            'total_menunggu' => Pembayaran::where('status_pembayaran', 'PENDING')->sum('jumlah_bayar'),
            'total_invoice' => Pembayaran::count(),
            'pembayaran_lunas' => Pembayaran::where('status_pembayaran', 'PAID')->count(),
            'pembayaran_pending' => Pembayaran::where('status_pembayaran', 'PENDING')->count(),
            'pembayaran_expired' => Pembayaran::where('status_pembayaran', 'EXPIRED')->count(),
        ];

        // Get document verification stats
        $berkasStats = [
            'total_dokumen' => BerkasPendaftar::count(),
            'terverifikasi' => BerkasPendaftar::where('status_verifikasi', 'DITERIMA')->count(),
            'ditolak' => BerkasPendaftar::where('status_verifikasi', 'DITOLAK')->count(),
            'menunggu' => BerkasPendaftar::where('status_verifikasi', 'PENDING')->count(),
        ];

        // Get recent registrations
        $recentPendaftars = Pendaftar::with(['dataSiswa', 'jurusan', 'pembayaran'])
                                     ->orderBy('created_at', 'desc')
                                     ->limit(10)
                                     ->get();

        // Get pending approvals
        $pendingApprovals = Pendaftar::with(['dataSiswa', 'jurusan'])
                                     ->where('status', 'SUBMIT')
                                     ->orderBy('created_at', 'asc')
                                     ->limit(5)
                                     ->get();

        // Get pending payments
        $pendingPayments = Pembayaran::with(['pendaftar.dataSiswa'])
                                     ->where('status_pembayaran', 'PENDING')
                                     ->orderBy('tanggal_expired', 'asc')
                                     ->limit(5)
                                     ->get();

        // Get pending documents
        $pendingDocuments = BerkasPendaftar::with(['pendaftar.dataSiswa'])
                                          ->where('status_verifikasi', 'PENDING')
                                          ->orderBy('created_at', 'asc')
                                          ->limit(5)
                                          ->get();

        return view('admin.dashboard', compact(
            'stats',
            'pendaftarByStatus',
            'pendaftarPerJurusan',
            'paymentStats',
            'berkasStats',
            'recentPendaftars',
            'pendingApprovals',
            'pendingPayments',
            'pendingDocuments'
        ));
    }
}