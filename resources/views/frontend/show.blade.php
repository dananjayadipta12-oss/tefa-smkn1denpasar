@extends('layouts.frontend')

@section('content')

<div style="background: linear-gradient(180deg, #0f172a 0%, #1e3a8a 40%, #eff6ff 100%); min-height:100vh; padding:60px 0;">

    <div class="container">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-5">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('frontend.index') }}" class="text-white text-decoration-none fw-semibold">
                        Home
                    </a>
                </li>

                <li class="breadcrumb-item active text-light" aria-current="page">
                    {{ $product->name }}
                </li>
            </ol>
        </nav>

        <!-- Detail Card -->
        <div class="card border-0 shadow-lg rounded-5 overflow-hidden"
            style="
                background: rgba(255,255,255,0.96);
                backdrop-filter: blur(12px);
            ">

            <div class="row g-0 align-items-center">

                <!-- Gambar -->
                <div class="col-lg-6 p-4">

                    @if($product->image)

                        <img 
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            class="img-fluid w-100 rounded-5 shadow object-fit-cover"
                            style="
                                height: 600px;
                                object-fit: cover;
                                transition: 0.4s ease;
                            "
                        >

                    @else

                        <div 
                            class="rounded-5 d-flex flex-column align-items-center justify-content-center text-secondary shadow-sm"
                            style="
                                height: 600px;
                                background: linear-gradient(135deg,#dbeafe,#eff6ff);
                                border:2px dashed #93c5fd;
                            "
                        >

                            <i class="bi bi-image display-1 mb-3"></i>

                            <h4 class="fw-bold">
                                Gambar Tidak Tersedia
                            </h4>

                        </div>

                    @endif

                </div>

                <!-- Detail -->
                <div class="col-lg-6 p-5">

                    <!-- Badge -->
                    <div class="d-flex gap-2 mb-4">

                        <span class="badge px-4 py-3 rounded-pill fw-bold"
                            style="
                                background:#1d4ed8;
                                font-size:14px;
                            ">
                            {{ $product->department->name }}
                        </span>

                        <span class="badge px-4 py-3 rounded-pill fw-bold
                            {{ $product->type == 'barang' ? 'bg-primary' : 'bg-warning text-dark' }}"
                            style="font-size:14px;">
                            {{ $product->type }}
                        </span>

                    </div>

                    <!-- Nama Produk -->
                    <h1 
                        class="fw-bold mb-4"
                        style="
                            font-size:4rem;
                            line-height:1;
                            color:#0f172a;
                        "
                    >
                        {{ $product->name }}
                    </h1>

                    <!-- Harga -->
                    <h2 
                        class="fw-bold mb-4"
                        style="
                            font-size:3.5rem;
                            color:#2563eb;
                        "
                    >
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </h2>

                    <!-- Stock -->
                    @if($product->type == 'barang')

                        <div class="mb-4">

                            @if($product->stock > 0)

                                <span class="badge rounded-pill px-4 py-3 fw-bold"
                                    style="
                                        background:#dbeafe;
                                        color:#1d4ed8;
                                        font-size:15px;
                                    ">
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    Ready {{ $product->stock }} Unit
                                </span>

                            @else

                                <span class="badge bg-danger rounded-pill px-4 py-3 fw-bold">
                                    <i class="bi bi-x-circle-fill me-2"></i>
                                    Stok Habis
                                </span>

                            @endif

                        </div>

                    @endif

                    <!-- Deskripsi -->
                    <div 
                        class="p-4 rounded-4 mb-5"
                        style="
                            background:#eff6ff;
                            border:1px solid #bfdbfe;
                        "
                    >

                        <h5 class="fw-bold mb-3"
                            style="color:#1e3a8a;">
                            Deskripsi Produk / Jasa
                        </h5>

                        <p 
                            class="mb-0 lh-lg"
                            style="
                                color:#475569;
                                font-size:17px;
                                white-space: pre-line;
                            "
                        >
                            {{ $product->description }}
                        </p>

                    </div>

                    <!-- WA -->
                    @php
                        $cleanPhone = preg_replace('/[^0-9]/', '', $product->whatsapp_number);
                        $encodedText = urlencode($product->whatsapp_message ?? 'Halo, saya tertarik dengan produk ' . $product->name);
                        $waUrl = "https://wa.me/{$cleanPhone}?text={$encodedText}";
                    @endphp

                    @if($product->type == 'barang' && $product->stock <= 0)

                        <button 
                            class="btn btn-secondary btn-lg w-100 py-4 rounded-pill fw-bold shadow"
                            disabled
                        >
                            <i class="bi bi-dash-circle me-2"></i>
                            Tidak Dapat Dipesan
                        </button>

                    @else

                        <a 
                            href="{{ $waUrl }}"
                            target="_blank"
                            class="btn btn-lg w-100 py-4 rounded-pill fw-bold shadow-lg border-0 d-flex align-items-center justify-content-center"
                            style="
                                background: linear-gradient(135deg,#1d4ed8,#60a5fa);
                                color:white;
                                font-size:20px;
                                transition:0.3s ease;
                            "
                        >

                            <i class="bi bi-whatsapp fs-3 me-3"></i>

                            Beli / Pesan Lewat WhatsApp

                        </a>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

@endsection