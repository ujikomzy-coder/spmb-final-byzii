<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftar_id')->constrained('pendaftar')->onDelete('cascade');
            $table->string('kode_invoice')->unique();
            $table->enum('metode_pembayaran', ['BANK_TRANSFER', 'E_WALLET', 'QRIS', 'CASH'])->default('BANK_TRANSFER');
            $table->decimal('jumlah_bayar', 10, 2);
            $table->enum('status_pembayaran', ['PENDING', 'PAID', 'EXPIRED', 'CANCELLED'])->default('PENDING');
            $table->timestamp('tanggal_bayar')->nullable();
            $table->timestamp('tanggal_expired')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('bukti_pembayaran')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            // Indexes
            $table->index(['pendaftar_id', 'status_pembayaran']);
            $table->index('kode_invoice');
            $table->index('tanggal_expired');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};