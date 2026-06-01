@extends('layouts.frontend')

@section('content')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* Menerapkan font global khusus untuk halaman ini */
        .tefa-container {
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* Tipografi Elegan untuk Judul */
        .font-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        [data-bs-toggle="collapse"][aria-expanded="true"] .arrow-toggle {
            transform: rotate(180deg);
        }

        .transition-300 {
            transition: transform 0.3s ease;
        }

        .btn-light:hover {
            background-color: #2f55d4 !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(47, 85, 212, 0.25);
        }

        .btn-light:hover .badge {
            background-color: #ffffff !important;
            color: #2f55d4 !important;
        }

        /* Card Layout Premium */
        .card-product {
            will-change: transform, box-shadow;
            font-family: 'Inter', sans-serif;
        }

        .card-product:hover {
            transform: translateY(-8px) !important;
            box-shadow: 0 1rem 2.5rem rgba(0, 0, 0, 0.08) !important;
        }

        /* Optimasi Judul Produk agar Elegan dan Konsisten */
        .product-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            color: #1e293b !important; /* Warna charcoal modern, lebih lembut dari hitam kaku */
            font-size: 0.98rem;
            line-height: 1.4; 
            height: 2.7rem;
            letter-spacing: -0.2px;
        }

        .product-price {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            letter-spacing: -0.3px;
        }

        .text-truncate-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>

    <div class="tefa-container">
        <div class="shadow-sm py-4 mb-4"
            style="background: linear-gradient(135deg, #2f55d4 0%, #1e3c96 100%); border-bottom: 4px solid #122766;">
            <div class="container">
                <div class="row align-items-center g-4">
                    <div class="col-md-6 d-flex align-items-center gap-3">
                        <div class="bg-white p-2 rounded-circle shadow-sm d-flex align-items-center justify-content-center"
                            style="width: 65px; height: 65px;">
                            <i class="bi bi-mortarboard-fill text-primary fs-2"></i>
                        </div>
                        <div class="text-white">
                            <h4 class="fw-bold m-0 text-uppercase tracking-wide font-heading"
                                style="font-size: 1.35rem; letter-spacing: 0.8px; font-weight: 800;">TEACHING FACTORY</h4>
                            <p class="m-0 opacity-85 fw-semibold text-uppercase small" style="color: #cbd5e1; letter-spacing: 0.5px;">
                                SMK NEGERI 1 DENPASAR
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <form action="{{ route('frontend.index') }}" method="GET">
                            <div class="input-group input-group-lg shadow-sm border border-white border-opacity-10 rounded-pill overflow-hidden bg-white">
                                <input type="text" name="search" class="form-control border-0 px-4 py-3"
                                    style="font-size: 0.95rem; font-family: 'Inter', sans-serif;" placeholder="Cari barang atau jasa"
                                    value="{{ request('search') }}">
                                <button class="btn btn-dark px-4 border-0 d-flex align-items-center justify-content-center"
                                    type="submit" style="background-color: #1a1d20;">
                                    <i class="bi bi-search fs-5"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div style="background-color: #f4f6f9; margin-top: -24px; padding-top: 24px; padding-bottom: 48px; min-height: 100vh;">
            <div class="container">

                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 12px;">
                            <div class="p-3 text-white d-flex align-items-center justify-content-between select-none"
                                style="background-color: #2f55d4; cursor: pointer; user-select: none;" data-bs-toggle="collapse"
                                data-bs-target="#collapseDepartments"
                                aria-expanded="{{ request('department') ? 'true' : 'false' }}"
                                aria-controls="collapseDepartments">
                                <span class="fw-bold tracking-wide text-uppercase font-heading" style="font-size: 0.85rem; font-weight: 700; letter-spacing: 0.5px;">
                                    <i class="bi bi-list-task me-2 fs-5"></i> Pilih Jurusan
                                </span>
                                <i class="bi bi-chevron-down arrow-toggle transition-300"></i>
                            </div>

                            <div class="collapse {{ request('department') ? 'show' : '' }}" id="collapseDepartments">
                                <div class="p-3" style="background-color: #ffffff;">
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('frontend.index', request()->only('search')) }}"
                                            class="btn btn-sm rounded-pill px-3 py-2 border-0 d-flex align-items-center gap-2 {{ !request('department') ? 'btn-primary fw-bold' : 'btn-light text-secondary' }}"
                                            style="font-size: 0.82rem; font-weight: 500; transition: all 0.2s ease;">
                                            <i class="bi bi-grid-1x2-fill opacity-75"></i> Semua Kategori
                                            <span class="badge {{ !request('department') ? 'bg-white text-primary' : 'bg-secondary bg-opacity-10 text-secondary' }}">All</span>
                                        </a>

                                        @php
                                            $icons = [
                                                'RPL' => 'bi-code-slash', 'TKJ' => 'bi-wifi', 'DKV' => 'bi-camera-fill',
                                                'PRF' => 'bi-film', 'DPIB' => 'bi-building', 'TAV' => 'bi-cpu',
                                                'TPM' => 'bi-gear-wide-connected', 'TKR' => 'bi-car-front-fill',
                                                'TSM' => 'bi-bicycle', 'TPTU' => 'bi-snow', 'TITL' => 'bi-lightning-charge-fill',
                                                'TKP' => 'bi-tools'
                                            ];
                                        @endphp

                                        @foreach($departments as $dept)
                                            @php
                                                $deptCode = strtoupper($dept->slug ?? $dept->name);
                                                $iconClass = $icons[$deptCode] ?? 'bi-bookmark-dash-fill';
                                            @endphp
                                            <a href="{{ route('frontend.index', ['department' => $dept->slug] + request()->only('search')) }}"
                                                class="btn btn-sm rounded-pill px-3 py-2 border-0 d-flex align-items-center gap-2 {{ request('department') == $dept->slug ? 'btn-primary fw-bold' : 'btn-light text-secondary' }}"
                                                style="font-size: 0.82rem; font-weight: 500; transition: all 0.2s ease;">
                                                <i class="bi {{ $iconClass }} opacity-75"></i> {{ $dept->name }}
                                                <span class="badge {{ request('department') == $dept->slug ? 'bg-white text-primary' : 'bg-primary bg-opacity-10 text-primary' }}">{{ $dept->products_count }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h3 class="fw-bold text-dark m-0 font-heading" style="font-weight: 800; letter-spacing: -0.5px;">Featured Products & Services</h3>
                        <p class="text-muted small mt-1 m-0">Temukan Produk & Layanan Unggulan di SMK NEGERI 1 DENPASAR</p>
                    </div>
                    @if(request('search') || request('department'))
                        <a href="{{ route('frontend.index') }}" class="btn btn-sm btn-secondary rounded-pill px-3" style="font-size: 0.8rem; font-weight: 500;">
                            <i class="bi bi-arrow-clockwise me-1"></i> Reset Filter & Pencarian
                        </a>
                    @endif
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="row g-4">
                            @forelse($products as $product)
                                <div class="col-sm-6 col-lg-4 col-xl-3">
                                    <div class="card h-100 border-0 shadow-sm card-product"
                                        style="border-radius: 16px; overflow: hidden; background: linear-gradient(180deg, rgba(244, 246, 249, 0.8) 0%, #ffffff 100%); transition: background 0.5s ease, transform 0.45s ease, box-shadow 0.45s ease;">
                                        <div class="position-relative">
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}"
                                                    class="card-img-top object-fit-cover product-img" style="height: 190px;"
                                                    alt="{{ $product->name }}" crossorigin="anonymous">
                                            @else
                                                <div class="bg-secondary bg-opacity-10 d-flex flex-column align-items-center justify-content-center text-muted"
                                                    style="height: 190px;">
                                                    <i class="bi bi-image h1 mb-0 opacity-50"></i>
                                                    <small class="mt-2 fw-medium">No Image Provided</small>
                                                </div>
                                            @endif

                                            <span class="position-absolute top-0 end-0 m-3 badge {{ $product->type == 'barang' ? 'bg-primary' : 'bg-warning text-dark' }} px-2.5 py-1.5 fw-bold text-capitalize shadow-sm rounded-pill"
                                                style="font-size: 0.7rem; letter-spacing: 0.3px;">
                                                {{ $product->type }}
                                            </span>
                                        </div>
                                        <div class="card-body d-flex flex-column p-3">
                                            <span class="text-primary small fw-bold text-uppercase tracking-wider mb-1"
                                                style="font-size: 0.68rem; letter-spacing: 0.5px;">
                                                {{ $product->department->name }}
                                            </span>
                                            
                                            <h6 class="card-title text-capitalize text-truncate-2 product-title">
                                                {{ $product->name }}
                                            </h6>
                                            
                                            <h5 class="text-danger mb-3 product-price" style="font-size: 1.15rem;">Rp
                                                {{ number_format($product->price, 0, ',', '.') }}
                                            </h5>

                                            @if($product->type == 'barang')
                                                @if($product->stock > 0)
                                                    <p class="small text-muted mb-3" style="font-size: 0.8rem;"><i
                                                            class="bi bi-box-seam me-1.5"></i>Stok: <b
                                                            class="text-dark">{{ $product->stock }}</b></p>
                                                @else
                                                    <span class="badge bg-danger bg-opacity-10 text-danger w-fit px-2.5 py-1.5 mb-3 rounded fw-bold text-start border border-danger border-opacity-10"
                                                        style="font-size: 0.7rem;"><i class="bi bi-exclamation-triangle-fill me-1"></i> Stok Habis</span>
                                                @endif
                                            @else
                                                <p class="small text-muted mb-3" style="font-size: 0.8rem;"><i
                                                        class="bi bi-lightning-charge-fill text-warning me-1.5"></i>Jasa / Pre-Order</p>
                                            @endif

                                            <div class="mt-auto d-grid">
                                                <a href="{{ route('frontend.show', $product->slug) }}"
                                                    class="btn btn-outline-primary border-2 fw-bold rounded-pill py-2"
                                                    style="font-size: 0.8rem; letter-spacing: 0.2px;">
                                                    <i class="bi bi-eye-fill me-1.5"></i> Lihat Detail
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

                        <div class="d-flex justify-content-center mt-5">
                            {{ $products->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/color-thief/2.3.0/color-thief.umd.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const colorThief = new ColorThief();
            const cards = document.querySelectorAll('.card-product');

            cards.forEach(card => {
                const img = card.querySelector('.product-img');
                if (!img) return;

                const applyDynamicColor = () => {
                    try {
                        if (img.naturalWidth === 0) return;

                        const rgb = colorThief.getColor(img);
                        // Integrasi warna lembut pastel meluruh ke putih murni (0.12 -> 0.03 -> #fff)
                        card.style.background = `linear-gradient(180deg, rgba(${rgb[0]}, ${rgb[1]}, ${rgb[2]}, 0.50) 0%, rgba(${rgb[0]}, ${rgb[1]}, ${rgb[2]}, 0.30) 60%, #ffffff 100%)`;
                    } catch (e) {
                        console.warn("Memicu mode fallback warna akibat kebijakan CORS browser.");
                        card.style.background = `linear-gradient(180deg, rgba(47, 85, 212, 0.04) 0%, rgba(255, 255, 255, 1) 100%)`;
                    }
                };

                if (img.complete) {
                    applyDynamicColor();
                } else {
                    img.addEventListener('load', applyDynamicColor);
                }
            });
        });
    </script>
@endsection

