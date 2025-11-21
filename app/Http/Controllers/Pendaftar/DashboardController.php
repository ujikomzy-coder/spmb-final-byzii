<?php

namespace App\Http\Controllers\Pendaftar;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use App\Models\BerkasPendaftar;
use App\Models\DataSiswa;
use App\Models\AsalSekolah;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Debug logging
        \Log::info('Dashboard accessed', ['user_id' => $user->id, 'user_role' => $user->role]);
        
        // Get pendaftar record with relationships
        $pendaftar = Pendaftar::where('user_id', $user->id)
                             ->with(['jurusan'])
                             ->first();
        
        // Get related data
        $berkas = collect();
        $dataSiswa = null;
        $asalSekolah = null;
        $pembayaran = null;
        $notifications = collect();
        
        if ($pendaftar) {
            $berkas = BerkasPendaftar::where('pendaftar_id', $pendaftar->id)->get();
            $dataSiswa = DataSiswa::where('pendaftar_id', $pendaftar->id)->first();
            $asalSekolah = AsalSekolah::where('pendaftar_id', $pendaftar->id)->first();
            $pembayaran = $pendaftar->pembayaran()->latest()->first();
            $notifications = Notifikasi::where('user_id', $user->id)
                                      ->where('status_baca', 'BELUM_DIBACA')
                                      ->orderBy('created_at', 'desc')
                                      ->limit(5)
                                      ->get();
        }

        return view('pendaftar.dashboard', compact(
            'pendaftar',
            'berkas',
            'dataSiswa',
            'asalSekolah',
            'pembayaran',
            'notifications'
        ));
    }

    public function updateProfile(Request $request)
    {
        try {
            $user = Auth::user();
            
            // Handle photo upload
            if ($request->hasFile('photo')) {
                $request->validate([
                    'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048'
                ]);
                
                // Delete old photo if exists
                if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                    Storage::disk('public')->delete($user->profile_photo);
                }
                
                $photoPath = $request->file('photo')->store('profile-photos', 'public');
                $user->profile_photo = $photoPath;
                $user->save();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Foto profil berhasil diperbarui'
                ]);
            }
            
            // Handle name update
            if ($request->has('name')) {
                $request->validate([
                    'name' => 'required|string|max:255'
                ]);
                
                $user->name = $request->name;
                $user->save();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Nama berhasil diperbarui'
                ]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada data yang diperbarui'
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal: ' . implode(', ', $e->validator->errors()->all())
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ]);
        }
    }

    public function changePassword(Request $request)
    {
        try {
            $request->validate([
                'current_password' => 'required',
                'new_password' => 'required|min:8',
                'new_password_confirmation' => 'required|same:new_password'
            ]);

            $user = Auth::user();

            // Check current password
            if (!\Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password lama tidak sesuai'
                ]);
            }

            // Update password
            $user->password = \Hash::make($request->new_password);
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Password berhasil diubah'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal: ' . implode(', ', $e->validator->errors()->all())
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem'
            ]);
        }
    }

    public function createPayment(Request $request)
    {
        $pendaftar = Pendaftar::where('user_id', Auth::id())->first();
        
        if (!$pendaftar || !$pendaftar->canPay()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat melakukan pembayaran saat ini'
            ], 400);
        }

        // Create new payment
        $payment = new Pembayaran();
        $payment->pendaftar_id = $pendaftar->id;
        $payment->kode_invoice = $payment->generateInvoiceCode();
        $payment->metode_pembayaran = $request->metode_pembayaran ?? 'BANK_TRANSFER';
        $payment->calculateTotal(200000, 0);
        $payment->tanggal_expired = now()->addHours(24);
        $payment->save();

        return response()->json([
            'success' => true,
            'payment' => $payment,
            'message' => 'Invoice pembayaran berhasil dibuat'
        ]);
    }

    public function getStatusUpdate()
    {
        $pendaftar = Pendaftar::where('user_id', Auth::id())->first();
        
        if (!$pendaftar) {
            return response()->json(['error' => 'Pendaftar not found'], 404);
        }

        return response()->json([
            'status' => $pendaftar->status,
            'statusText' => $pendaftar->statusBadge['text'],
            'statusClass' => $pendaftar->statusBadge['class'],
            'updated_at' => $pendaftar->updated_at->format('d F Y, H:i'),
            'updated_at_human' => $pendaftar->updated_at->diffForHumans(),
            'can_pay' => $pendaftar->canPay(),
            'is_paid' => $pendaftar->isPaid()
        ]);
    }

    public function generateCashReceipt()
    {
        $pendaftar = Pendaftar::where('user_id', Auth::id())->first();
        
        if (!$pendaftar || !$pendaftar->canPay()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat membuat struk pembayaran'
            ], 400);
        }

        // Generate unique receipt code
        $receiptCode = 'CASH-' . $pendaftar->nomor_pendaftaran . '-' . date('YmdHis');
        
        // Create payment record for cash
        $payment = Pembayaran::create([
            'pendaftar_id' => $pendaftar->id,
            'kode_invoice' => $receiptCode,
            'metode_pembayaran' => 'CASH',
            'jumlah_bayar' => 200000,
            'status_pembayaran' => 'PENDING',
            'tanggal_expired' => now()->addDays(7), // 7 days for cash payment
            'keterangan' => 'Pembayaran cash - menunggu verifikasi'
        ]);

        return response()->json([
            'success' => true,
            'receipt_code' => $receiptCode,
            'payment_id' => $payment->id,
            'amount' => 200000,
            'expired_at' => $payment->tanggal_expired->format('d F Y, H:i'),
            'message' => 'Struk pembayaran cash berhasil dibuat'
        ]);
    }

    public function processOnlinePayment(Request $request)
    {
        $pendaftar = Pendaftar::where('user_id', Auth::id())->first();
        
        if (!$pendaftar || !$pendaftar->canPay()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat melakukan pembayaran online'
            ], 400);
        }

        $request->validate([
            'payment_method' => 'required|in:bank_transfer,e_wallet,qris'
        ]);

        // Create payment record
        $payment = Pembayaran::create([
            'pendaftar_id' => $pendaftar->id,
            'kode_invoice' => 'INV-' . $pendaftar->nomor_pendaftaran . '-' . date('YmdHis'),
            'metode_pembayaran' => strtoupper($request->payment_method),
            'jumlah_bayar' => 200000,
            'status_pembayaran' => 'PENDING',
            'tanggal_expired' => now()->addHours(24),
            'keterangan' => 'Pembayaran online via ' . $request->payment_method
        ]);

        // In real implementation, integrate with payment gateway here
        // For demo, we'll simulate payment gateway response
        $paymentUrl = $this->generatePaymentGatewayUrl($payment);

        return response()->json([
            'success' => true,
            'payment_url' => $paymentUrl,
            'payment_id' => $payment->id,
            'invoice_code' => $payment->kode_invoice,
            'amount' => $payment->jumlah_bayar,
            'expired_at' => $payment->tanggal_expired->format('d F Y, H:i'),
            'message' => 'Silakan lanjutkan pembayaran'
        ]);
    }

    private function generatePaymentGatewayUrl($payment)
    {
        // Simulate payment gateway URL generation
        // In real implementation, integrate with Midtrans, Xendit, etc.
        return route('payment.gateway', ['invoice' => $payment->kode_invoice]);
    }

    public function markNotificationAsRead($id)
    {
        $notification = Notifikasi::where('id', $id)
                                 ->where('user_id', Auth::id())
                                 ->first();
        
        if ($notification && $notification->status_baca === 'BELUM_DIBACA') {
            $notification->update([
                'status_baca' => 'SUDAH_DIBACA',
                'read_at' => now()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Notifikasi ditandai sebagai dibaca'
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Notifikasi tidak ditemukan'
        ], 404);
    }

    public function getUnreadNotifications()
    {
        $notifications = Notifikasi::where('user_id', Auth::id())
                                  ->where('status_baca', 'BELUM_DIBACA')
                                  ->orderBy('created_at', 'desc')
                                  ->get();
        
        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $notifications->count()
        ]);
    }

    public function getPaymentStatus()
    {
        $pendaftar = Pendaftar::where('user_id', Auth::id())->first();

        if (!$pendaftar) {
            return response()->json(['error' => 'Pendaftar not found'], 404);
        }

        $payment = Pembayaran::where('pendaftar_id', $pendaftar->id)->latest()->first();

        return response()->json([
            'has_payment' => $payment ? true : false,
            'payment' => $payment ? [
                'id' => $payment->id,
                'invoice_code' => $payment->kode_invoice,
                'status' => $payment->status_pembayaran,
                'amount' => $payment->jumlah_bayar,
                'method' => $payment->metode_pembayaran,
                'expired_at' => $payment->tanggal_expired?->format('d F Y, H:i'),
                'paid_at' => $payment->tanggal_bayar?->format('d F Y, H:i')
            ] : null
        ]);
    }

    public function downloadDocument($id)
    {
        try {
            $berkas = BerkasPendaftar::where('id', $id)
                                    ->whereHas('pendaftar', function($q) {
                                        $q->where('user_id', Auth::id());
                                    })
                                    ->first();

            if (!$berkas) {
                abort(404, 'Document not found');
            }

            $filePath = $berkas->file_path;
            if (!Storage::disk('public')->exists($filePath)) {
                abort(404, 'File not found on server');
            }

            $fullPath = storage_path('app/public/' . $filePath);
            $fileName = $berkas->nama_file ?? 'document.pdf';
            
            return response()->file($fullPath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $fileName . '"'
            ]);
        } catch (\Exception $e) {
            abort(404, 'Document not accessible');
        }
    }

    public function refreshData()
    {
        $user = Auth::user();
        $pendaftar = Pendaftar::where('user_id', $user->id)->first();

        if (!$pendaftar) {
            return response()->json(['error' => 'Pendaftar not found'], 404);
        }

        $unreadNotifications = Notifikasi::where('user_id', $user->id)
                                        ->where('status_baca', 'BELUM_DIBACA')
                                        ->count();

        return response()->json([
            'pendaftar' => [
                'status' => $pendaftar->status,
                'updated_at' => $pendaftar->updated_at->format('d F Y, H:i'),
            ],
            'unread_notifications' => $unreadNotifications,
        ]);
    }

    public function storePayment(Request $request)
    {
        try {
            $user = Auth::user();
            $pendaftar = Pendaftar::where('user_id', $user->id)->firstOrFail();

            // Validate input
            $validated = $request->validate([
                'pendaftar_id' => 'required|exists:pendaftar,id',
                'payment_method' => 'required|in:bank,ewallet,cash',
                'amount' => 'required|numeric|min:1',
                'proof_data' => 'required|string',
                'status' => 'required|string'
            ]);

            // Generate unique invoice code
            $invoiceCode = 'INV-' . $pendaftar->nomor_pendaftaran . '-' . date('YmdHis');

            // Map payment method to database enum values
            $paymentMethodMap = [
                'bank' => 'BANK_TRANSFER',
                'ewallet' => 'E_WALLET',
                'cash' => 'CASH',
                'qris' => 'QRIS'
            ];
            
            $metode_pembayaran = $paymentMethodMap[$validated['payment_method']] ?? 'BANK_TRANSFER';

            // Create payment record (PENDING status for admin verification)
            $pembayaran = Pembayaran::create([
                'pendaftar_id' => $pendaftar->id,
                'kode_invoice' => $invoiceCode,
                'metode_pembayaran' => $metode_pembayaran,
                'jumlah_bayar' => $validated['amount'],
                'bukti_pembayaran' => $validated['proof_data'],
                'status_pembayaran' => 'PENDING',
                'tanggal_bayar' => now(),
                'keterangan' => 'Menunggu verifikasi admin'
            ]);
            
            // Keep pendaftar status as ADM_PASS (don't change to PAID yet)
            // Admin will change to PAID after verification

            // Create notification for user
            Notifikasi::create([
                'user_id' => $pendaftar->user_id,
                'tipe_notifikasi' => 'INFO',
                'judul' => 'Pembayaran Diterima',
                'pesan' => 'Pembayaran Anda telah diterima dan sedang diverifikasi oleh admin. Mohon tunggu konfirmasi.',
                'data' => ['pembayaran_id' => $pembayaran->id],
                'status_baca' => 'BELUM_DIBACA',
                'tanggal_kirim' => now()
            ]);
            
            // Create notification for ALL ADMIN users
            $adminUsers = \App\Models\User::whereIn('role', ['admin', 'verifikator', 'keuangan'])->get();
            foreach ($adminUsers as $adminUser) {
                Notifikasi::create([
                    'user_id' => $adminUser->id,
                    'tipe_notifikasi' => 'PAYMENT',
                    'judul' => 'Pembayaran Baru',
                    'pesan' => "Pembayaran baru dari {$user->name} ({$pendaftar->nomor_pendaftaran}) sebesar Rp " . number_format($validated['amount'], 0, ',', '.') . " via {$metode_pembayaran}",
                    'data' => [
                        'pembayaran_id' => $pembayaran->id,
                        'pendaftar_id' => $pendaftar->id,
                        'user_name' => $user->name,
                        'amount' => $validated['amount'],
                        'method' => $metode_pembayaran
                    ],
                    'status_baca' => 'BELUM_DIBACA',
                    'tanggal_kirim' => now()
                ]);
            }

            // Log activity (if model exists)
            try {
                if (class_exists('\App\Models\LogAktivitas')) {
                    \App\Models\LogAktivitas::create([
                        'user_id' => $user->id,
                        'action' => 'payment_submission',
                        'target_type' => 'pembayaran',
                        'target_id' => $pembayaran->id,
                        'data_baru' => json_encode([
                            'method' => $validated['payment_method'],
                            'amount' => $validated['amount'],
                            'status' => 'PENDING'
                        ]),
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent(),
                    ]);
                }
            } catch (\Exception $e) {
                // Log activity failed, but don't break the payment process
                \Log::warning('Failed to log payment activity: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil dicatat',
                'payment_id' => $pembayaran->id,
                'invoice_code' => $invoiceCode,
                'receipt_data' => [
                    'user_name' => $user->name,
                    'registration_number' => $pendaftar->nomor_pendaftaran,
                    'amount' => $validated['amount'],
                    'method' => $metode_pembayaran,
                    'date' => now()->format('d F Y'),
                    'time' => now()->format('H:i'),
                    'invoice_code' => $invoiceCode
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function showProfile()
    {
        $user = Auth::user();
        $pendaftar = $user->pendaftar;

        if (!$pendaftar) {
            return view('pendaftar.profile', ['pendaftar' => null, 'dataSiswa' => null]);
        }

        $dataSiswa = DataSiswa::where('pendaftar_id', $pendaftar->id)->first();

        return view('pendaftar.profile', compact('pendaftar', 'dataSiswa'));
    }

    public function confirmPayment(Request $request, $pembayaranId)
    {
        try {
            $pembayaran = Pembayaran::where('id', $pembayaranId)
                                   ->whereHas('pendaftar', function($q) {
                                       $q->where('user_id', Auth::id());
                                   })
                                   ->firstOrFail();

            $pembayaran->update([
                'status_pembayaran' => 'PENDING',
                'tanggal_bayar' => now()
            ]);

            return back()->with('success', 'Pembayaran dikonfirmasi. Menunggu verifikasi admin.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function paymentHistory()
    {
        $user = Auth::user();
        $pendaftar = $user->pendaftar;

        if (!$pendaftar) {
            return redirect()->route('pendaftar.dashboard');
        }

        $pembayarans = Pembayaran::where('pendaftar_id', $pendaftar->id)
                                ->orderBy('created_at', 'desc')
                                ->paginate(10);

        return view('pendaftar.payment-history', compact('pembayarans'));
    }

    public function notificationList(Request $request)
    {
        $user = Auth::user();
        
        $query = Notifikasi::where('user_id', $user->id)
                          ->orderBy('created_at', 'desc');

        if ($request->filter === 'unread') {
            $query->where('status_baca', 'BELUM_DIBACA');
        }

        $notifications = $query->paginate(15);

        return view('pendaftar.notifications', compact('notifications'));
    }

    public function markAsRead(Notifikasi $notifikasi)
    {
        if ($notifikasi->user_id !== Auth::id()) {
            abort(403);
        }

        if ($notifikasi->status_baca === 'BELUM_DIBACA') {
            $notifikasi->update([
                'status_baca' => 'SUDAH_DIBACA',
                'read_at' => now()
            ]);
        }

        return back()->with('success', 'Notifikasi ditandai sudah dibaca');
    }

    public function markAllAsRead()
    {
        Notifikasi::where('user_id', Auth::id())
                 ->where('status_baca', 'BELUM_DIBACA')
                 ->update([
                     'status_baca' => 'SUDAH_DIBACA',
                     'read_at' => now()
                 ]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca');
    }

    public function downloadHasilPendaftaran()
    {
        $user = Auth::user();
        $pendaftar = Pendaftar::where('user_id', $user->id)->first();

        if (!$pendaftar || $pendaftar->status !== 'LULUS') {
            return back()->with('error', 'Hasil pendaftaran belum tersedia');
        }

        $dataSiswa = DataSiswa::where('pendaftar_id', $pendaftar->id)->first();
        $asalSekolah = AsalSekolah::where('pendaftar_id', $pendaftar->id)->first();
        $dataOrtu = $pendaftar->dataOrtu;
        $pembayaran = $pendaftar->pembayaran()->where('status_pembayaran', 'VERIFIED')->latest()->first();

        $pdf = Pdf::loadView('pendaftar.pdf.hasil-pendaftaran', compact(
            'pendaftar',
            'dataSiswa',
            'asalSekolah',
            'dataOrtu',
            'pembayaran'
        ));

        return $pdf->download('Hasil-Pendaftaran-' . $pendaftar->nomor_pendaftaran . '.pdf');
    }

    public function uploadUlangBerkas(Request $request, $id)
    {
        $berkas = BerkasPendaftar::where('id', $id)
                                ->whereHas('pendaftar', function($q) {
                                    $q->where('user_id', Auth::id());
                                })
                                ->first();

        if (!$berkas) {
            return back()->with('error', 'Berkas tidak ditemukan');
        }

        if ($berkas->status_verifikasi !== 'DITOLAK') {
            return back()->with('error', 'Hanya berkas yang ditolak yang dapat diupload ulang');
        }

        $request->validate([
            'file' => 'required|file|max:5120|mimes:pdf,jpg,jpeg,png'
        ]);

        // Delete old file
        if (Storage::disk('public')->exists($berkas->file_path)) {
            Storage::disk('public')->delete($berkas->file_path);
        }

        // Upload new file
        $file = $request->file('file');
        $fileName = time() . '_' . $berkas->jenis_berkas . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('berkas_pendaftar', $fileName, 'public');

        // Update berkas
        $berkas->update([
            'nama_file' => $fileName,
            'file_path' => $filePath,
            'ukuran_file' => $file->getSize(),
            'status_verifikasi' => 'PENDING',
            'catatan' => null,
            'verified_by' => null,
            'verified_at' => null,
        ]);

        return back()->with('success', 'Berkas berhasil diupload ulang. Menunggu verifikasi.');
    }
}
