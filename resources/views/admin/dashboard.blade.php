@extends('layouts.admin')

@section('admin_content')
<div class="row mb-4">
    <div class="col">
        <h2 class="fw-bold text-dark"><i class="bi bi-grid-1x2-fill me-2 text-success"></i>Dashboard Ringkasan</h2>
        <p class="text-muted">Selamat datang di panel kendali Teaching Factory SMK Negeri 1 Denpasar.</p>
    </div>
</div>

<!-- Kartu Statistik -->
<div class="row g-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted text-uppercase small fw-bold mb-1">Total Jurusan</h6>
                    <h2 class="fw-bold mb-0 text-dark">{{ $totalDepartments }}</h2>
                </div>
                <div class="bg-success bg-opacity-10 p-3 rounded text-success">
                    <i class="bi bi-building fs-2 lh-1"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted text-uppercase small fw-bold mb-1">Katalog Produk</h6>
                    <h2 class="fw-bold mb-0 text-dark">{{ $totalProducts }}</h2>
                </div>
                <div class="bg-primary bg-opacity-10 p-3 rounded text-primary">
                    <i class="bi bi-box-seam fs-2 lh-1"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted text-uppercase small fw-bold mb-1">Tipe Barang</h6>
                    <h2 class="fw-bold mb-0 text-dark">{{ $totalBarang }}</h2>
                </div>
                <div class="bg-info bg-opacity-10 p-3 rounded text-info">
                    <i class="bi bi-tag-fill fs-2 lh-1"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted text-uppercase small fw-bold mb-1">Tipe Jasa</h6>
                    <h2 class="fw-bold mb-0 text-dark">{{ $totalJasa }}</h2>
                </div>
                <div class="bg-warning bg-opacity-10 p-3 rounded text-warning">
                    <i class="bi bi-lightning-charge-fill fs-2 lh-1"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Informasi Sistem Hint -->
<div class="card border-0 shadow-sm mt-4 p-4 bg-white" style="border-radius: 12px;">
    <h5 class="fw-bold text-dark mb-2"><i class="bi bi-info-circle-fill text-success me-2"></i>Panduan Cepat Admin</h5>
    <p class="text-muted mb-0">
        Gunakan menu di samping kiri untuk mengelola kategori jurusan sekolah yang berpartisipasi, memperbarui entri produk/jasa komersial siswa, serta melakukan penyesuaian teks sambutan hero dan nomor kontak resmi Customer Service utama web TeFa.
    </p>
</div>
@endsection