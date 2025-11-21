<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftar;
use App\Models\Pembayaran;
use App\Models\User;
use App\Models\Notifikasi;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        try {
            // Get statistics with error handling
            $totalPendaftar = Pendaftar::count();
            $menungguVerifikasi = Pendaftar::where('status', 'SUBMIT')->count();
            $sudahVerifikasi = Pendaftar::whereIn('status', ['ADM_PASS', 'PAID', 'LULUS'])->count();
            $pembayaranLunas = Pendaftar::whereIn('status', ['PAID', 'LULUS'])->count();
            $ditolak = Pendaftar::where('status', 'ADM_REJECT')->count();
            
            // Calculate payment statistics
            try {
                $totalPendapatan = Pembayaran::where('status_pembayaran', 'PAID')->sum('jumlah_bayar');
                $sudahBayar = Pembayaran::where('status_pembayaran', 'PAID')->count();
                $belumBayar = Pendaftar::where('status', 'ADM_PASS')
                    ->whereNotExists(function($query) {
                        $query->select('id')
                              ->from('pembayaran')
                              ->whereColumn('pembayaran.pendaftar_id', 'pendaftar.id')
                              ->where('status_pembayaran', 'PAID');
                    })->count();
            } catch (\Exception $e) {
                $totalPendapatan = 0;
                $sudahBayar = 0;
                $belumBayar = 0;
            }
        } catch (\Exception $e) {
            // Fallback values if database error
            $totalPendaftar = 0;
            $menungguVerifikasi = 0;
            $sudahVerifikasi = 0;
            $pembayaranLunas = 0;
            $ditolak = 0;
            $totalPendapatan = 0;
            $sudahBayar = 0;
            $belumBayar = 0;
        }

        return view('admin.dashboard', compact(
            'totalPendaftar',
            'menungguVerifikasi', 
            'sudahVerifikasi',
            'pembayaranLunas',
            'ditolak',
            'totalPendapatan',
            'sudahBayar',
            'belumBayar'
        ));
    }

    public function verifikasi()
    {
        $pendaftar = Pendaftar::with(['user', 'jurusan', 'dataSiswa', 'dataOrangTua', 'asalSekolah', 'berkasPendaftar'])
            ->where('status', 'SUBMIT')
            ->orderBy('created_at', 'asc')
            ->paginate(20);

        // Calculate verification statistics
        $verifiedToday = Pendaftar::whereIn('status', ['ADM_PASS', 'ADM_REJECT'])
            ->whereDate('updated_at', Carbon::today())
            ->count();
        
        $rejectedTotal = Pendaftar::where('status', 'ADM_REJECT')->count();
        
        // Calculate average verification time (in minutes)
        $avgTime = Pendaftar::whereIn('status', ['ADM_PASS', 'ADM_REJECT'])
            ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, created_at, updated_at)) as avg_minutes')
            ->value('avg_minutes');
        $avgTime = $avgTime ? round($avgTime) : 0;

        return view('admin.verifikasi', compact('pendaftar', 'verifiedToday', 'rejectedTotal', 'avgTime'));
    }

    public function approve($id)
    {
        try {
            $pendaftar = Pendaftar::findOrFail($id);

            if ($pendaftar->status !== 'SUBMIT') {
                return response()->json(['success' => false, 'message' => 'Status tidak valid untuk verifikasi']);
            }

            $pendaftar->update([
                'status' => 'ADM_PASS',
                'catatan_penolakan' => null
            ]);

            // Create notification if Notifikasi model exists
            try {
                Notifikasi::create([
                    'user_id' => $pendaftar->user_id,
                    'type' => 'success',
                    'title' => 'Pendaftaran Diterima',
                    'message' => 'Selamat! Pendaftaran Anda telah diterima. Silakan lanjutkan ke pembayaran.',
                    'data' => ['pendaftar_id' => $pendaftar->id]
                ]);
            } catch (\Exception $e) {
                // Continue if notification creation fails
            }

            // Log activity if LogAktivitas model exists
            try {
                \App\Models\LogAktivitas::create([
                    'user_id' => auth()->id(),
                    'action' => 'approve_pendaftaran',
                    'target_type' => 'pendaftar',
                    'target_id' => $pendaftar->id,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);
            } catch (\Exception $e) {
                // Continue if logging fails
            }

            // Return JSON for AJAX requests
            if (request()->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Pendaftaran berhasil diterima']);
            }

            return redirect()->route('admin.dashboard')->with('success', 'Pendaftaran berhasil diterima');
        } catch (\Exception $e) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
            }
            return redirect()->back()->with('error', 'Terjadi kesalahan');
        }
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'catatan' => 'required|string|max:500'
        ]);

        $pendaftar = Pendaftar::findOrFail($id);

        if ($pendaftar->status !== 'SUBMIT') {
            return response()->json(['success' => false, 'message' => 'Status tidak valid untuk verifikasi']);
        }

        $pendaftar->update([
            'status' => 'ADM_REJECT',
            'catatan_penolakan' => $request->catatan
        ]);

        // Create notification
        Notifikasi::create([
            'user_id' => $pendaftar->user_id,
            'type' => 'error',
            'title' => 'Pendaftaran Ditolak',
            'message' => 'Maaf, pendaftaran Anda ditolak. ' . $request->catatan,
            'data' => ['pendaftar_id' => $pendaftar->id]
        ]);

        // Log activity
        \App\Models\LogAktivitas::create([
            'user_id' => auth()->id(),
            'action' => 'reject_pendaftaran',
            'target_type' => 'pendaftar',
            'target_id' => $pendaftar->id,
            'data_lama' => ['status' => 'SUBMIT'],
            'data_baru' => ['status' => 'ADM_REJECT', 'catatan' => $request->catatan],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return response()->json(['success' => true, 'message' => 'Pendaftaran berhasil ditolak']);
    }

    public function dataSiswa()
    {
        $siswa = Pendaftar::with(['user', 'jurusan', 'dataSiswa'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.data-siswa', compact('siswa'));
    }

    public function detailSiswa($id)
    {
        try {
            $siswa = Pendaftar::with(['user', 'jurusan', 'dataSiswa', 'dataOrangTua', 'asalSekolah', 'berkasPendaftar'])
                ->findOrFail($id);

            $html = view('admin.partials.detail-siswa', compact('siswa'))->render();
            
            return response()->json([
                'success' => true,
                'html' => $html
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data siswa tidak ditemukan'
            ]);
        }
    }

    public function pembayaran()
    {
        try {
            // Get all payments including PENDING ones for admin verification
            $pembayaran = Pembayaran::with(['pendaftar', 'pendaftar.user'])
                ->orderBy('created_at', 'desc')
                ->paginate(20);

            // Calculate payment statistics
            $totalPendapatan = Pembayaran::where('status_pembayaran', 'PAID')->sum('jumlah_bayar');
            $sudahBayar = Pembayaran::where('status_pembayaran', 'PAID')->count();
            $menungguVerifikasi = Pembayaran::where('status_pembayaran', 'PENDING')->count();
            $totalPendaftar = Pendaftar::count();
            $belumBayar = Pendaftar::where('status', 'ADM_PASS')
                ->whereNotExists(function($query) {
                    $query->select('id')
                          ->from('pembayaran')
                          ->whereColumn('pembayaran.pendaftar_id', 'pendaftar.id');
                })->count();
        } catch (\Exception $e) {
            $pembayaran = collect()->paginate(20);
            $totalPendapatan = 0;
            $sudahBayar = 0;
            $menungguVerifikasi = 0;
            $totalPendaftar = 0;
            $belumBayar = 0;
        }

        return view('admin.pembayaran', compact('pembayaran', 'totalPendapatan', 'sudahBayar', 'menungguVerifikasi', 'belumBayar', 'totalPendaftar'));
    }
    
    public function approvePembayaranPending($id)
    {
        try {
            $pembayaran = Pembayaran::with('pendaftar')->findOrFail($id);
            $pendaftar = $pembayaran->pendaftar;

            if ($pembayaran->status_pembayaran !== 'PENDING') {
                return response()->json(['success' => false, 'message' => 'Pembayaran sudah diverifikasi']);
            }

            // Update payment status to PAID
            $pembayaran->update([
                'status_pembayaran' => 'PAID',
                'verified_by' => auth()->id(),
                'verified_at' => now()
            ]);
            
            // Update pendaftar status to PAID
            $pendaftar->update(['status' => 'PAID']);

            // Create notification for student
            Notifikasi::create([
                'user_id' => $pendaftar->user_id,
                'type' => 'success',
                'title' => 'Pembayaran Diverifikasi',
                'message' => 'Pembayaran Anda telah diverifikasi dan diterima. Selamat! Proses pendaftaran telah selesai.',
                'data' => ['pembayaran_id' => $pembayaran->id]
            ]);

            return response()->json(['success' => true, 'message' => 'Pembayaran berhasil diverifikasi']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }
    
    public function rejectPembayaran(Request $request, $id)
    {
        try {
            $request->validate([
                'alasan' => 'required|string|max:500'
            ]);
            
            $pembayaran = Pembayaran::with('pendaftar')->findOrFail($id);
            $pendaftar = $pembayaran->pendaftar;

            if ($pembayaran->status_pembayaran !== 'PENDING') {
                return response()->json(['success' => false, 'message' => 'Pembayaran sudah diverifikasi']);
            }

            // Update payment status to REJECTED
            $pembayaran->update([
                'status_pembayaran' => 'REJECTED',
                'keterangan' => $request->alasan,
                'verified_by' => auth()->id(),
                'verified_at' => now()
            ]);

            // Create notification for student
            Notifikasi::create([
                'user_id' => $pendaftar->user_id,
                'type' => 'error',
                'title' => 'Pembayaran Ditolak',
                'message' => 'Pembayaran Anda ditolak. Alasan: ' . $request->alasan . '. Silakan lakukan pembayaran ulang.',
                'data' => ['pembayaran_id' => $pembayaran->id]
            ]);

            return response()->json(['success' => true, 'message' => 'Pembayaran berhasil ditolak']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    public function laporan()
    {
        try {
            $totalPendaftar = Pendaftar::count();
            $sudahBayar = Pembayaran::where('status_pembayaran', 'PAID')->count();
            $belumBayar = Pendaftar::where('status', 'ADM_PASS')->whereNotIn('id', function($query) {
                $query->select('pendaftar_id')->from('pembayaran')->where('status_pembayaran', 'PAID');
            })->count();
            $totalPendapatan = Pembayaran::where('status_pembayaran', 'PAID')->sum('jumlah_bayar');
        } catch (\Exception $e) {
            $totalPendaftar = 0;
            $sudahBayar = 0;
            $belumBayar = 0;
            $totalPendapatan = 0;
        }

        return view('admin.laporan', compact('totalPendaftar', 'sudahBayar', 'belumBayar', 'totalPendapatan'));
    }

    public function pengaturan()
    {
        return view('admin.pengaturan');
    }

    public function getNotifications()
    {
        try {
            $notifications = [];
            
            // Recent registrations waiting for verification
            $recentSubmissions = Pendaftar::where('status', 'SUBMIT')
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->limit(3)
                ->get();
            
            foreach ($recentSubmissions as $submission) {
                $notifications[] = [
                    'message' => 'Pendaftar baru: ' . ($submission->user->name ?? 'Unknown') . ' menunggu verifikasi',
                    'time' => $submission->created_at->diffForHumans(),
                    'type' => 'verification'
                ];
            }
            
            // Recent payments needing verification
            $recentPayments = Pembayaran::where('status_pembayaran', 'PAID')
                ->with(['pendaftar', 'pendaftar.user'])
                ->whereHas('pendaftar', function($query) {
                    $query->where('status', 'PAID');
                })
                ->orderBy('created_at', 'desc')
                ->limit(2)
                ->get();
            
            foreach ($recentPayments as $payment) {
                $notifications[] = [
                    'message' => 'Pembayaran dari ' . ($payment->pendaftar->user->name ?? 'Unknown') . ' perlu verifikasi penerimaan',
                    'time' => $payment->created_at->diffForHumans(),
                    'type' => 'payment_verification'
                ];
            }
            
            // Recent accepted students
            $recentAccepted = Pendaftar::where('status', 'LULUS')
                ->with('user')
                ->orderBy('updated_at', 'desc')
                ->limit(2)
                ->get();
            
            foreach ($recentAccepted as $accepted) {
                $notifications[] = [
                    'message' => ($accepted->user->name ?? 'Unknown') . ' telah resmi diterima sebagai peserta didik baru',
                    'time' => $accepted->updated_at->diffForHumans(),
                    'type' => 'acceptance'
                ];
            }
            
            // Sort by time (most recent first)
            usort($notifications, function($a, $b) {
                return strtotime($b['time']) - strtotime($a['time']);
            });
            
            return response()->json([
                'success' => true,
                'notifications' => array_slice($notifications, 0, 5),
                'count' => count($notifications)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'notifications' => [],
                'count' => 0
            ]);
        }
    }

    public function verifikasiPembayaran()
    {
        $pembayaran = Pembayaran::with(['pendaftar', 'pendaftar.user'])
            ->where('status_pembayaran', 'PAID')
            ->whereHas('pendaftar', function($query) {
                $query->where('status', 'PAID');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.verifikasi-pembayaran', compact('pembayaran'));
    }

    public function approvePembayaran($id)
    {
        try {
            $pembayaran = Pembayaran::with('pendaftar')->findOrFail($id);
            $pendaftar = $pembayaran->pendaftar;

            if ($pendaftar->status !== 'PAID') {
                return response()->json(['success' => false, 'message' => 'Status tidak valid untuk verifikasi']);
            }

            $pendaftar->update(['status' => 'LULUS']);

            // Create notification for student
            try {
                Notifikasi::create([
                    'user_id' => $pendaftar->user_id,
                    'type' => 'success',
                    'title' => 'Selamat! Anda Diterima',
                    'message' => 'Selamat! Anda telah resmi menjadi peserta didik baru di SMK Bakti Nusantara 666. Selamat datang di keluarga besar kami!',
                    'data' => ['pendaftar_id' => $pendaftar->id]
                ]);
            } catch (\Exception $e) {
                // Continue if notification creation fails
            }

            if (request()->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Siswa berhasil diterima sebagai peserta didik baru']);
            }

            return redirect()->back()->with('success', 'Siswa berhasil diterima sebagai peserta didik baru');
        } catch (\Exception $e) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
            }
            return redirect()->back()->with('error', 'Terjadi kesalahan');
        }
    }

    public function getPendaftarDetail($id)
    {
        try {
            $pendaftar = Pendaftar::with(['user', 'jurusan', 'berkasPendaftar'])->findOrFail($id);

            $html = '<div class="space-y-6">';
            
            // Basic Info
            $html .= '<div class="bg-gray-50 rounded-xl p-6">';
            $html .= '<h4 class="text-lg font-semibold text-gray-900 mb-4"><i class="fas fa-user mr-2 text-blue-600"></i>Data Pendaftar</h4>';
            $html .= '<div class="space-y-3">';
            $html .= '<div class="flex justify-between"><span class="text-gray-600">Nama:</span><span class="font-medium">' . ($pendaftar->user->name ?? '-') . '</span></div>';
            $html .= '<div class="flex justify-between"><span class="text-gray-600">Email:</span><span class="font-medium">' . ($pendaftar->user->email ?? '-') . '</span></div>';
            $html .= '<div class="flex justify-between"><span class="text-gray-600">No. Pendaftaran:</span><span class="font-medium">' . ($pendaftar->nomor_pendaftaran ?? '-') . '</span></div>';
            $html .= '<div class="flex justify-between"><span class="text-gray-600">Jurusan:</span><span class="font-medium">' . ($pendaftar->jurusan->nama_jurusan ?? '-') . '</span></div>';
            $html .= '</div></div>';
            
            // Documents
            $html .= '<div class="bg-gray-50 rounded-xl p-6">';
            $html .= '<h4 class="text-lg font-semibold text-gray-900 mb-4"><i class="fas fa-file-alt mr-2 text-orange-600"></i>Berkas Upload</h4>';
            $html .= '<div class="space-y-3">';
            
            if ($pendaftar->berkasPendaftar && $pendaftar->berkasPendaftar->count() > 0) {
                foreach ($pendaftar->berkasPendaftar as $berkas) {
                    $fileUrl = asset('storage/' . $berkas->file_path);
                    $html .= '<div class="flex items-center justify-between p-3 bg-white rounded-lg border">';
                    $html .= '<div class="flex items-center">';
                    $html .= '<i class="fas fa-file text-blue-600 mr-3"></i>';
                    $html .= '<div>';
                    $html .= '<p class="font-medium text-sm">' . ($berkas->jenis_berkas ?? 'Document') . '</p>';
                    $html .= '<p class="text-xs text-gray-500">Klik untuk melihat</p>';
                    $html .= '</div></div>';
                    $html .= '<a href="' . $fileUrl . '" target="_blank" class="px-3 py-1 bg-blue-600 text-white text-xs rounded-lg hover:bg-blue-700 transition-colors"><i class="fas fa-eye mr-1"></i>Lihat</a>';
                    $html .= '</div>';
                }
            } else {
                $html .= '<p class="text-gray-500 text-center py-4">Belum ada berkas yang diupload</p>';
            }
            
            $html .= '</div></div></div>';

            return response()->json([
                'success' => true,
                'html' => $html
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan: ' . $e->getMessage()
            ]);
        }
    }
}