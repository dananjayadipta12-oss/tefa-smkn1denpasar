@extends('layouts.frontend')

@section('content')
<div class="container my-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('frontend.index') }}" class="text-success text-decoration-none fw-medium">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <!-- Detail Box -->
    <div class="card border-0 shadow-sm p-4 p-md-5 bg-white" style="border-radius: 16px;">
        <div class="row g-5">
            <!-- Kolom Gambar Kiri -->
            <div class="col-md-6">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid w-100 rounded-3 shadow-sm object-fit-cover" style="max-height: 450px;" alt="{{ $product->name }}">
                @else
                    <div class="bg-secondary bg-opacity-10 rounded-3 d-flex flex-column text-muted align-items-center justify-content-center border" style="height: 350px;">
                        <i class="bi bi-image display-2"></i>
                        <span class="fw-medium">Gambar Tidak Tersedia</span>
                    </div>
                @endif
            </div>

            <!-- Kolom Deskripsi & Aksi Kanan -->
            <div class="col-md-6 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-success px-3 py-2 text-uppercase fw-bold">{{ $product->department->name }}</span>
                        <span class="badge {{ $product->type == 'barang' ? 'bg-primary' : 'bg-warning text-dark' }} px-3 py-2 text-uppercase fw-bold">{{ $product->type }}</span>
                    </div>
                    
                    <h1 class="fw-bold text-dark display-6 mb-3">{{ $product->name }}</h1>
                    <h2 class="text-danger fw-bold display-6 mb-4">Rp {{ number_format($product->price, 0, ',', '.') }}</h2>
                    
                    @if($product->type == 'barang')
                        <div class="mb-4">
                            <span class="text-muted">Ketersediaan Barang:</span>
                            @if($product->stock > 0)
                                <span class="badge bg-success ms-2 px-2.5 py-1.5 fw-bold"><i class="bi bi-check-circle-fill me-1"></i> Ready {{ $product->stock }} Unit</span>
                            @else
                                <span class="badge bg-danger ms-2 px-2.5 py-1.5 fw-bold"><i class="bi bi-x-circle-fill me-1"></i> Habis</span>
                            @endif
                        </div>
                    @endif

                    <h5 class="fw-bold text-secondary border-bottom pb-2 mb-3">Deskripsi Produk / Jasa</h5>
                    <p class="text-muted lh-base" style="white-space: pre-line;">{{ $product->description }}</p>
                </div>

                <div class="mt-4 border-top pt-4">
                    @php
                        $cleanPhone = preg_replace('/[^0-9]/', '', $product->whatsapp_number);
                        $encodedText = urlencode($product->whatsapp_message ?? 'Halo, saya tertarik dengan produk ' . $product->name);
                        $waUrl = "https://wa.me/{$cleanPhone}?text={$encodedText}";
                    @endphp
                    
                    @if($product->type == 'barang' && $product->stock <= 0)
                        <button class="btn btn-secondary btn-lg w-100 py-3 rounded-pill fw-bold" disabled>
                            <i class="bi bi-dash-circle me-2"></i> Tidak Dapat Dipesan (Stok Habis)
                        </button>
                    @else
                        <a href="{{ $waUrl }}" target="_blank" class="btn btn-whatsapp btn-lg w-100 py-3 rounded-pill fw-bold shadow-sm d-flex align-items-center justify-content-center">
                            <i class="bi bi-whatsapp fs-4 me-2"></i> Beli / Pesan Lewat WhatsApp
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection