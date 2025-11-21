@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 font-weight-bold text-dark">Edit Data Pendaftar</h1>
            <p class="text-muted">{{ $pendaftar->nomor_pendaftaran }}</p>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h6 class="m-0 font-weight-bold">Formulir Edit</h6>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.pendaftar.update', $pendaftar->id) }}">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label><strong>Nama Lengkap</strong></label>
                            <input type="text" class="form-control" value="{{ $pendaftar->dataSiswa?->nama_lengkap ?? '-' }}" disabled>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label><strong>Email</strong></label>
                            <input type="email" class="form-control" value="{{ $pendaftar->user?->email ?? '-' }}" disabled>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label><strong>Jurusan <span class="text-danger">*</span></strong></label>
                            <select name="jurusan_id" class="form-select @error('jurusan_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Jurusan --</option>
                                @foreach($jurusans as $j)
                                    <option value="{{ $j->id }}" {{ $pendaftar->jurusan_id == $j->id ? 'selected' : '' }}>
                                        {{ $j->nama_jurusan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('jurusan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label><strong>Status <span class="text-danger">*</span></strong></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="SUBMIT" {{ $pendaftar->status == 'SUBMIT' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                                <option value="ADM_APPROVE" {{ $pendaftar->status == 'ADM_APPROVE' ? 'selected' : '' }}>Lolos Administrasi</option>
                                <option value="ADM_REJECT" {{ $pendaftar->status == 'ADM_REJECT' ? 'selected' : '' }}>Ditolak Administrasi</option>
                                <option value="PAYMENT_PENDING" {{ $pendaftar->status == 'PAYMENT_PENDING' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                                <option value="PAYMENT_VERIFIED" {{ $pendaftar->status == 'PAYMENT_VERIFIED' ? 'selected' : '' }}>Pembayaran Terverifikasi</option>
                                <option value="PAID" {{ $pendaftar->status == 'PAID' ? 'selected' : '' }}>Sudah Bayar</option>
                                <option value="LULUS" {{ $pendaftar->status == 'LULUS' ? 'selected' : '' }}>Diterima</option>
                                <option value="TIDAK_LULUS" {{ $pendaftar->status == 'TIDAK_LULUS' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label><strong>Nilai Rata-rata</strong></label>
                            <input type="number" step="0.01" name="nilai_rata" class="form-control @error('nilai_rata') is-invalid @enderror" 
                                   value="{{ $pendaftar->nilai_rata ?? '' }}" min="0" max="100">
                            @error('nilai_rata')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label><strong>Catatan Penolakan</strong></label>
                            <textarea name="catatan_penolakan" class="form-control @error('catatan_penolakan') is-invalid @enderror" 
                                      rows="3" placeholder="Hanya untuk status ditolak...">{{ $pendaftar->catatan_penolakan ?? '' }}</textarea>
                            @error('catatan_penolakan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group mt-4">
                    <a href="{{ route('admin.pendaftar.show', $pendaftar->id) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection