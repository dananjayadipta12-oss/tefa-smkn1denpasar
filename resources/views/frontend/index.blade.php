@extends('layouts.frontend')

@section('content')
<!-- Hero Section -->
<div class="hero-section text-center">
    <div class="container px-4">
        <h1 class="display-5 fw-bold mb-3">{{ $setting->hero_title ?? 'Teaching Factory Skensa' }}</h1>
        <p class="lead mb-4 max-w-2xl mx-auto">{{ $setting->hero_subtitle ?? 'Katalog Produk & Jasa Unggulan' }}</p>
    </div>
</div>

<!-- Main Section -->
<div class="container my-5">
    <div class="row">
        <!-- Sidebar Filter Kiri -->
        <div class="col-lg-3 mb-4">
            <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 90px; z-index: 10;">
                <h5 class="fw-bold mb-3 text-success"><i class="bi bi-funnel me-2"></i>Filter Jurusan</h5>
                <div class="list-group list-group-flush">
                    <a href="{{ route('frontend.index', request()->only('search')) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 px-0 {{ !request('department') ? 'fw-bold text-success' : '' }}">
                        Semua Kategori <span class="badge bg-secondary rounded-pill">All</span>
                    </a>
                    @foreach($departments as $dept)
                    <a href="{{ route('frontend.index', ['department' => $dept->slug] + request()->only('search')) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 px-0 {{ request('department') == $dept->slug ? 'fw-bold text-success' : '' }}">
                        {{ $dept->name }}
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill">{{ $dept->products_count }}</span>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Kolom Utama List Produk -->
        <div class="col-lg-9">
            <!-- Search Form -->
            <form action="{{ route('frontend.index') }}" method="GET" class="mb-4">
                @if(request('department'))
                    <input type="hidden" name="department" value="{{ request('department') }}">
                @endif
                <div class="input-group input-group-lg shadow-sm rounded">
                    <input type="text" name="search" class="form-control border-0" placeholder="Cari barang atau jasa yang Anda butuhkan..." value="{{ request('search') }}">
                    <button class="btn btn-success px-4" type="submit"><i class="bi bi-search me-2"></i>Cari</button>
                </div>
            </form>

            <!-- Grid List -->
            <div class="row g-4">
                @forelse($products as $product)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 card-product">
                        <div class="position-relative">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top object-fit-cover" style="height: 200px; border-top-left-radius: 12px; border-top-right-radius: 12px;" alt="{{ $product->name }}">
                            @else
                                <div class="bg-secondary bg-opacity-20 d-flex flex-column align-items-center justify-content-center text-muted" style="height: 200px; border-top-left-radius: 12px; border-top-right-radius: 12px;">
                                    <i class="bi bi-image h1 mb-0"></i>
                                    <small>No Image Provided</small>
                                </div>
                            @endif
                            <span class="position-absolute top-0 end-0 m-3 badge {{ $product->type == 'barang' ? 'bg-primary' : 'bg-warning text-dark' }} uppercase px-2.5 py-1.5 fw-bold text-capitalize shadow-sm">
                                {{ $product->type }}
                            </span>
                        </div>
                        <div class="card-body d-flex flex-column p-4">
                            <span class="text-success small fw-bold text-uppercase tracking-wider mb-1">{{ $product->department->name }}</span>
                            <h5 class="card-title fw-bold text-dark mb-2">{{ $product->name }}</h5>
                            <h4 class="text-danger fw-bold mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</h4>
                            
                            @if($product->type == 'barang')
                                @if($product->stock > 0)
                                    <p class="small text-muted mb-3"><i class="bi bi-box-seam me-1"></i> Stok tersedia: <b class="text-dark">{{ $product->stock }}</b></p>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger w-fit px-2.5 py-1.5 mb-3 rounded fw-bold text-start border border-danger border-opacity-20"><i class="bi bi-exclamation-triangle-fill me-1"></i> Stok Habis</span>
                                @endif
                            @else
                                <p class="small text-muted mb-3"><i class="bi bi-lightning-charge me-1"></i> Jasa / Pre-Order</p>
                            @endif

                            <div class="mt-auto d-grid gap-2">
                                <a href="{{ route('frontend.show', $product->slug) }}" class="btn btn-outline-success border-2 fw-semibold rounded-pill">
                                    <i class="bi bi-eye-fill me-1"></i> Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-inbox text-muted display-1"></i>
                    <h4 class="mt-3 fw-bold text-secondary">Produk tidak ditemukan</h4>
                    <p class="text-muted">Coba kata kunci pencarian atau filter jurusan lainnya.</p>
                </div>
                @endforelse
            </div>

            <!-- Pagination Bar -->
            <div class="d-flex justify-content-center mt-5">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection