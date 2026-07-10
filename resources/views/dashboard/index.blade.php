@extends('layout.main')

@section('content')
<div class="row">
    <div class="col-md-12 mb-4">
        <h2 class="fw-bold text-dark">Dashboard Perpustakaan</h2>
        <p class="text-muted">Selamat datang di Sistem Informasi Perpustakaan (SIMPUS) El-Rahma.</p>
    </div>
</div>

<!-- Kotak Ringkasan Statistik 4 Kolom -->
<div class="row g-3">
    <div class="col-md-3">
        <div class="card bg-primary text-white border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center py-4">
                <div>
                    <h3 class="fw-bold mb-1">{{ $total_buku }}</h3>
                    <div class="small opacity-75">Total Koleksi Buku</div>
                </div>
                <div style="font-size: 2.5rem; opacity: 0.8;">📚</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center py-4">
                <div>
                    <h3 class="fw-bold mb-1">{{ $total_anggota }}</h3>
                    <div class="small opacity-75">Anggota Terdaftar</div>
                </div>
                <div style="font-size: 2.5rem; opacity: 0.8;">👥</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center py-4">
                <div>
                    <h3 class="fw-bold mb-1">{{ $total_pinjam }}</h3>
                    <div class="small opacity-75">Buku Dipinjam</div>
                </div>
                <div style="font-size: 2.5rem; opacity: 0.8;">🔄</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center py-4">
                <div>
                    <h3 class="fw-bold mb-1">{{ $buku_tersedia }}</h3>
                    <div class="small opacity-75">Buku Tersedia</div>
                </div>
                <div style="font-size: 2.5rem; opacity: 0.8;">✅</div>
            </div>
        </div>
    </div>
</div>

<!-- Informasi Tambahan untuk Mengisi Ruang Kosong -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="mb-0 fw-bold text-dark">📌 Log Aktivitas Sistem</h5>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-muted">
                            <tr>
                                <th>No</th>
                                <th>Nama Pengguna</th>
                                <th>Aktivitas Modul</th>
                                <th>Status Sistem</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Administrator</td>
                                <td>Mengakses Halaman Utama SIMPUS</td>
                                <td><span class="badge bg-success bg-opacity-10 text-success px-3 py-2">Aktif</span></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Sistem Database</td>
                                <td>Sinkronisasi Relasi Tabel Peminjaman Berhasil</td>
                                <td><span class="badge bg-info bg-opacity-10 text-info px-3 py-2">Normal</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection