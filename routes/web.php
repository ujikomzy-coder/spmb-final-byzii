<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PendaftarController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\BerkasController;
use App\Http\Controllers\Admin\LogAktivitasController;
use App\Http\Controllers\Admin\NotifikasiController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Pendaftar\DashboardController as PendaftarDashboardController;
use App\Http\Controllers\Pendaftar\DaftarController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Public Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.store');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.store');
Route::get('/auth/otp/verify', [RegisterController::class, 'showOtpForm'])->name('auth.otp.verify');
Route::post('/auth/otp/verify', [RegisterController::class, 'verifyOtp'])->name('auth.otp.verify.store');

// Authenticated User Routes
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [PendaftarDashboardController::class, 'index'])->name('dashboard');
});

// Pendaftar Routes
Route::middleware(['auth'])->prefix('pendaftar')->name('pendaftar.')->group(function () {
    Route::get('/dashboard', [PendaftarDashboardController::class, 'index'])->name('dashboard');
    Route::get('/daftar', [DaftarController::class, 'index'])->name('daftar');
    Route::post('/daftar', [DaftarController::class, 'store'])->name('store');
    
    // Wilayah AJAX Routes
    Route::get('/wilayah/kecamatan/{kabupaten}', [DaftarController::class, 'getKecamatan'])->name('wilayah.kecamatan');
    Route::get('/wilayah/kelurahan/{kecamatan}', [DaftarController::class, 'getKelurahan'])->name('wilayah.kelurahan');
    
    Route::get('/test-form', function() { return view('test-form'); })->name('test-form');
    Route::get('/test-simple', function() { return view('test-simple'); })->name('test-simple');
    Route::get('/status/{nomor_pendaftaran}', [DaftarController::class, 'checkStatus'])->name('check-status');
    Route::get('/pembayaran', [DaftarController::class, 'showPaymentForm'])->name('payment-form');
    
    // Profile Management
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [PendaftarDashboardController::class, 'showProfile'])->name('show');
        Route::post('/update', [PendaftarDashboardController::class, 'updateProfile'])->name('update');
        Route::post('/change-password', [PendaftarDashboardController::class, 'changePassword'])->name('change-password');
    });
    
    // Payment Management
    Route::prefix('payment')->name('payment.')->group(function () {
        Route::get('/', [DaftarController::class, 'showPaymentForm'])->name('show');
        Route::post('/store', [PendaftarDashboardController::class, 'storePayment'])->name('store');
        Route::post('/confirm/{pembayaran}', [PendaftarDashboardController::class, 'confirmPayment'])->name('confirm');
        Route::get('/history', [PendaftarDashboardController::class, 'paymentHistory'])->name('history');
    });
    
    // Pembayaran Routes
    Route::prefix('pembayaran')->name('pembayaran.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Pendaftar\PembayaranController::class, 'index'])->name('index');
        Route::post('/upload', [\App\Http\Controllers\Pendaftar\PembayaranController::class, 'uploadBukti'])->name('upload');
    });
    
    // Documents
    Route::get('/document/{id}', [PendaftarDashboardController::class, 'downloadDocument'])->name('document.view');
    Route::post('/berkas/{id}/upload-ulang', [PendaftarDashboardController::class, 'uploadUlangBerkas'])->name('berkas.upload-ulang');
    
    // Notifications
    Route::prefix('notifications')->name('notification.')->group(function () {
        Route::get('/', [PendaftarDashboardController::class, 'notificationList'])->name('list');
        Route::post('/{notifikasi}/read', [PendaftarDashboardController::class, 'markAsRead'])->name('mark-read');
        Route::post('/read-all', [PendaftarDashboardController::class, 'markAllAsRead'])->name('mark-all-read');
    });
    
    // Download Hasil Pendaftaran
    Route::get('/download-hasil', [PendaftarDashboardController::class, 'downloadHasilPendaftaran'])->name('download-hasil');
});

// Verifikator Routes
Route::middleware(['auth', 'verifikator'])->prefix('verifikator')->name('verifikator.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Verifikator\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pendaftar', [\App\Http\Controllers\Verifikator\DashboardController::class, 'pendaftar'])->name('pendaftar.index');
    Route::get('/pendaftar/{pendaftar}', [\App\Http\Controllers\Verifikator\DashboardController::class, 'show'])->name('pendaftar.show');
    Route::post('/pendaftar/{pendaftar}/verify', [\App\Http\Controllers\Verifikator\DashboardController::class, 'verify'])->name('pendaftar.verify');
    Route::post('/pendaftar/{pendaftar}/reject', [\App\Http\Controllers\Verifikator\DashboardController::class, 'reject'])->name('pendaftar.reject');
    Route::post('/berkas/{berkas}/verify', [\App\Http\Controllers\Verifikator\DashboardController::class, 'verifyBerkas'])->name('berkas.verify');
    Route::get('/siswa', [\App\Http\Controllers\Verifikator\DashboardController::class, 'dataSiswa'])->name('siswa.index');
});

// Keuangan Routes
Route::middleware(['auth', 'keuangan'])->prefix('keuangan')->name('keuangan.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Keuangan\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pembayaran', [\App\Http\Controllers\Keuangan\DashboardController::class, 'pembayaran'])->name('pembayaran.index');
    Route::get('/pembayaran/{pembayaran}', [\App\Http\Controllers\Keuangan\DashboardController::class, 'show'])->name('pembayaran.show');
    Route::post('/pembayaran/{pembayaran}/verify', [\App\Http\Controllers\Keuangan\DashboardController::class, 'verify'])->name('pembayaran.verify');
    Route::post('/pembayaran/{pembayaran}/reject', [\App\Http\Controllers\Keuangan\DashboardController::class, 'reject'])->name('pembayaran.reject');
    Route::get('/siswa', [\App\Http\Controllers\Keuangan\DashboardController::class, 'dataSiswa'])->name('siswa.index');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard & Overview
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/overview', [DashboardController::class, 'overview'])->name('overview');
    Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
    
    // Pendaftar Management (Complex)
    Route::prefix('pendaftar')->name('pendaftar.')->group(function () {
        Route::get('/', [PendaftarController::class, 'index'])->name('index');
        Route::get('/verification', [PendaftarController::class, 'verification'])->name('verification');
        Route::get('/{pendaftar}', [PendaftarController::class, 'show'])->name('show');
        Route::put('/{pendaftar}', [PendaftarController::class, 'update'])->name('update');
        Route::delete('/{pendaftar}', [PendaftarController::class, 'destroy'])->name('destroy');
        Route::get('/{pendaftar}/edit', [PendaftarController::class, 'edit'])->name('edit');
        
        // Verification Actions
        Route::post('/{pendaftar}/approve', [PendaftarController::class, 'approve'])->name('approve');
        Route::post('/{pendaftar}/reject', [PendaftarController::class, 'reject'])->name('reject');
        Route::post('/{pendaftar}/verify-documents', [PendaftarController::class, 'verifyDocuments'])->name('verify-documents');
        Route::post('/{pendaftar}/send-notification', [PendaftarController::class, 'sendNotification'])->name('send-notification');
        
        // Export
        Route::get('/export/excel', [PendaftarController::class, 'exportExcel'])->name('export-excel');
        Route::get('/export/pdf', [PendaftarController::class, 'exportPdf'])->name('export-pdf');
        
        // Batch Operations
        Route::post('/batch/approve', [PendaftarController::class, 'batchApprove'])->name('batch-approve');
        Route::post('/batch/reject', [PendaftarController::class, 'batchReject'])->name('batch-reject');
    });

    // Payment Management (Complex)
    Route::prefix('pembayaran')->name('pembayaran.')->group(function () {
        Route::get('/', [PembayaranController::class, 'index'])->name('index');
        Route::get('/verification', [PembayaranController::class, 'verification'])->name('verification');
        Route::get('/expired', [PembayaranController::class, 'expired'])->name('expired');
        Route::get('/{pembayaran}', [PembayaranController::class, 'show'])->name('show');
        
        // Verification Actions
        Route::post('/{pembayaran}/verify', [PembayaranController::class, 'verify'])->name('verify');
        Route::post('/{pembayaran}/reject', [PembayaranController::class, 'reject'])->name('reject');
        Route::post('/{pembayaran}/cancel', [PembayaranController::class, 'cancel'])->name('cancel');
        Route::post('/{pembayaran}/mark-paid', [PembayaranController::class, 'markPaid'])->name('mark-paid');
        
        // Invoice Management
        Route::post('/', [PembayaranController::class, 'store'])->name('store');
        Route::post('/{pembayaran}/regenerate', [PembayaranController::class, 'regenerateInvoice'])->name('regenerate');
        Route::get('/{pembayaran}/invoice', [PembayaranController::class, 'downloadInvoice'])->name('invoice');
        
        // Export & Reports
        Route::get('/export/excel', [PembayaranController::class, 'exportExcel'])->name('export-excel');
        Route::get('/export/pdf', [PembayaranController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/reports/daily', [PembayaranController::class, 'dailyReport'])->name('daily-report');
        Route::get('/reports/monthly', [PembayaranController::class, 'monthlyReport'])->name('monthly-report');
    });

    // Penerimaan Siswa
    Route::prefix('penerimaan')->name('penerimaan.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\PenerimaanController::class, 'index'])->name('index');
        Route::post('/{pendaftar}/terima', [\App\Http\Controllers\Admin\PenerimaanController::class, 'terima'])->name('terima');
    });

    // Document/Berkas Management (Complex)
    Route::prefix('berkas')->name('berkas.')->group(function () {
        Route::get('/', [BerkasController::class, 'index'])->name('index');
        Route::get('/pending', [BerkasController::class, 'pending'])->name('pending');
        Route::get('/verified', [BerkasController::class, 'verified'])->name('verified');
        Route::get('/rejected', [BerkasController::class, 'rejected'])->name('rejected');
        Route::get('/pendaftar/{pendaftar}', [BerkasController::class, 'showByPendaftar'])->name('pendaftar');
        Route::get('/{berkas}', [BerkasController::class, 'show'])->name('show');
        
        // Verification Actions
        Route::post('/{berkas}/verify', [BerkasController::class, 'verify'])->name('verify');
        Route::post('/{berkas}/reject', [BerkasController::class, 'reject'])->name('reject');
        Route::post('/pendaftar/{pendaftar}/verify-all', [BerkasController::class, 'verifyAll'])->name('verify-all');
        Route::post('/pendaftar/{pendaftar}/reject-all', [BerkasController::class, 'rejectAll'])->name('reject-all');
        
        // File Management
        Route::get('/{berkas}/download', [BerkasController::class, 'download'])->name('download');
        Route::post('/{berkas}/delete', [BerkasController::class, 'deleteFile'])->name('delete');
        
        // Export & Reports
        Route::get('/export/excel', [BerkasController::class, 'exportExcel'])->name('export-excel');
    });

    // Activity Logging
    Route::prefix('log-aktivitas')->name('log.')->group(function () {
        Route::get('/', [LogAktivitasController::class, 'index'])->name('index');
        Route::get('/{logAktivitas}', [LogAktivitasController::class, 'show'])->name('show');
        Route::get('/filter/by-user/{user}', [LogAktivitasController::class, 'byUser'])->name('by-user');
        Route::get('/filter/by-action/{action}', [LogAktivitasController::class, 'byAction'])->name('by-action');
        Route::get('/export/excel', [LogAktivitasController::class, 'exportExcel'])->name('export-excel');
        Route::post('/delete-old', [LogAktivitasController::class, 'deleteOldLogs'])->name('delete-old');
    });

    // Notification Management
    Route::prefix('notifikasi')->name('notifikasi.')->group(function () {
        Route::get('/', [NotifikasiController::class, 'index'])->name('index');
        Route::post('/send', [NotifikasiController::class, 'send'])->name('send');
        Route::post('/broadcast', [NotifikasiController::class, 'broadcast'])->name('broadcast');
        Route::get('/{notifikasi}', [NotifikasiController::class, 'show'])->name('show');
        Route::post('/{notifikasi}/read', [NotifikasiController::class, 'markAsRead'])->name('mark-read');
        Route::delete('/{notifikasi}', [NotifikasiController::class, 'delete'])->name('delete');
        Route::post('/delete-read', [NotifikasiController::class, 'deleteRead'])->name('delete-read');
    });
});

// API Routes for Dashboard
Route::prefix('api')->middleware(['auth'])->group(function () {
    Route::get('/check-status', [PendaftarDashboardController::class, 'getStatusUpdate']);
    Route::get('/notifications', [PendaftarDashboardController::class, 'getUnreadNotifications']);
    Route::get('/payment-status', [PendaftarDashboardController::class, 'getPaymentStatus']);
    Route::get('/refresh-data', [PendaftarDashboardController::class, 'refreshData']);
});
