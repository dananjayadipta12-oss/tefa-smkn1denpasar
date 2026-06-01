@extends('layouts.admin')

@section('admin_content')
    <style>
        /* 1. BACKGROUND UTAMA: Gradasi Aurora/Mesh yang Mewah & Estetik */
        .admin-page-wrapper {
            margin: -1.5rem;
            padding: 2.5rem;
            background:
                radial-gradient(at 0% 0%, rgba(20, 184, 166, 0.15) 0px, transparent 45%),
                radial-gradient(at 100% 0%, rgba(14, 165, 233, 0.15) 0px, transparent 45%),
                radial-gradient(at 50% 50%, rgba(99, 102, 241, 0.08) 0px, transparent 60%),
                radial-gradient(at 100% 100%, rgba(20, 184, 166, 0.1) 0px, transparent 50%),
                linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        }

        /* 2. CARD GLASSMORPHISM */
        .luxury-card {
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px) saturate(160%);
            -webkit-backdrop-filter: blur(20px) saturate(160%);
            border: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow:
                0 4px 30px rgba(0, 0, 0, 0.03),
                0 20px 40px rgba(15, 23, 42, 0.04);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .luxury-card:hover {
            box-shadow:
                0 10px 40px rgba(0, 0, 0, 0.04),
                0 30px 60px rgba(15, 23, 42, 0.06);
        }

        .sidebar-card {
            border-left: 6px solid #0f766e;
            background: rgba(248, 250, 252, 0.75);
        }

        /* 3. DROPDOWN ANIMATION CUSTOM (STABIL & ULTRA SMOOTH) */
        .custom-dropdown-btn {
            border-radius: 14px;
            border: 1px solid rgba(148, 163, 184, 0.3);
            background-color: rgba(255, 255, 255, 0.6) !important;
            padding: 0.75rem 1.2rem;
            color: #1e293b !important;
            text-align: left;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .custom-dropdown-btn:focus,
        .custom-dropdown-btn[aria-expanded="true"] {
            border-color: #0d9488;
            box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.15);
            background-color: #ffffff !important;
        }

        /* Perbaikan CSS: Menggunakan class bawaan Bootstrap (.show) agar animasi sinkron */
        .custom-dropdown-menu {
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.8);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            padding: 0.5rem;
            width: 100%;
            max-height: 250px;
            /* Batasi tinggi jika jurusan terlalu banyak agar bisa di-scroll */
            overflow-y: auto;

            /* Animasi transisi halus saat Bootstrap memicu .show */
            display: block !important;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s;
        }

        .custom-dropdown-menu.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .custom-dropdown-item {
            padding: 0.7rem 1rem;
            border-radius: 10px;
            color: #334155;
            font-weight: 500;
            transition: all 0.15s ease;
            cursor: pointer;
        }

        .custom-dropdown-item:hover {
            background-color: #e0f2fe;
            color: #0369a1;
        }

        /* 4. FORM CONTROL LAINNYA */
        .form-control {
            border-radius: 14px;
            border: 1px solid rgba(148, 163, 184, 0.3);
            background-color: rgba(255, 255, 255, 0.5);
            padding: 0.75rem 1.2rem;
            color: #1e293b;
            transition: all 0.25s ease;
        }

        .form-control:focus {
            border-color: #0d9488;
            box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.15);
            background-color: #ffffff;
        }

        .btn-gradient-primary {
            background: linear-gradient(135deg, #0d9488 0%, #115e59 100%);
            color: #fff;
            border: none;
            border-radius: 14px;
            padding: 0.85rem 2rem;
            font-weight: 700;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-gradient-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(13, 148, 136, 0.3);
        }

        .btn-hover-soft {
            color: #334155 !important;
            background-color: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 12px;
            transition: all 0.25s ease;
        }

        .btn-hover-soft:hover {
            background-color: #e0f2fe;
            color: #0369a1 !important;
            transform: translateX(-5px);
            box-shadow: 0 8px 20px rgba(3, 105, 161, 0.15);
        }

        .badge-step {
            background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%);
            padding: 0.6rem 0.9rem;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 700;
            box-shadow: 0 6px 15px rgba(13, 148, 136, 0.2);
        }

        .custom-input-group {
            border: 1px solid rgba(148, 163, 184, 0.3);
            border-radius: 14px;
            overflow: hidden;
            background-color: rgba(255, 255, 255, 0.5);
        }

        .custom-input-group .form-control {
            border: none !important;
            background: transparent !important;
        }

        .custom-input-group-text {
            background: rgba(255, 255, 255, 0.3);
            border: none;
            font-weight: 600;
        }
    </style>

    <div class="admin-page-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-5 pb-3 border-bottom border-white border-2">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item small text-uppercase tracking-wider"><a href="#"
                                class="text-muted text-decoration-none fw-medium">Katalog</a></li>
                        <li class="breadcrumb-item small text-uppercase tracking-wider active fw-bold"
                            style="color: #0f766e;" aria-current="page">Management Editor</li>
                    </ol>
                </nav>
                <h2 class="fw-bold text-dark m-0 d-flex align-items-center"
                    style="letter-spacing: -1.2px; font-size: 2.2rem;">
                    <i class="bi bi-pencil-square me-3" style="color: #0f766e;"></i>Edit Detail Produk
                </h2>
            </div>
            <a href="{{ route('admin.products.index') }}"
                class="btn btn-hover-soft fw-bold px-4 py-2 d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <input type="hidden" name="type" id="hidden_type" value="{{ old('type', $product->type) }}">
            <input type="hidden" name="department_id" id="hidden_department_id"
                value="{{ old('department_id', $product->department_id) }}">

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card luxury-card p-4 h-100">
                        <div class="d-flex align-items-center mb-4">
                            <span class="badge badge-step me-3 text-white">01</span>
                            <h5 class="fw-bold text-dark m-0">Informasi Utama Produk</h5>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small text-uppercase tracking-wider"
                                style="font-size: 0.75rem;">Nama Item <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-lg fw-semibold"
                                value="{{ old('name', $product->name) }}" required
                                placeholder="Contoh: Paket Premium Branding Bundling">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small text-uppercase tracking-wider"
                                style="font-size: 0.75rem;">Deskripsi Eksklusif</label>
                            <textarea name="description" rows="8" class="form-control"
                                placeholder="Tuliskan spesifikasi lengkap, keunggulan estetik, dan value produk ini...">{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div class="mt-auto pt-4 border-top border-white border-2">
                            <div class="d-flex align-items-center mb-4">
                                <span class="badge badge-step me-3 text-white">02</span>
                                <h5 class="fw-bold text-dark m-0">Integrasi Transaksi & WhatsApp</h5>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-secondary small text-uppercase tracking-wider"
                                        style="font-size: 0.75rem;">No. WhatsApp PIC <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group custom-input-group shadow-sm">
                                        <span class="input-group-text custom-input-group-text text-success"><i
                                                class="bi bi-whatsapp"></i></span>
                                        <input type="text" name="whatsapp_number" class="form-control"
                                            value="{{ old('whatsapp_number', $product->whatsapp_number) }}" required
                                            placeholder="628xxxxxxxxxx">
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-secondary small text-uppercase tracking-wider"
                                        style="font-size: 0.75rem;">Template Pesan Otomatis</label>
                                    <input type="text" name="whatsapp_message" class="form-control shadow-sm"
                                        value="{{ old('whatsapp_message', $product->whatsapp_message) }}"
                                        placeholder="Halo, saya ingin memesan item ini...">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="d-flex flex-column gap-4">

                        <div class="card luxury-card sidebar-card p-4">
                            <h6 class="fw-bold text-dark mb-4 text-uppercase tracking-wider border-bottom border-white border-2 pb-2"
                                style="font-size: 0.8rem;">Atribut Kontrol</h6>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary small text-uppercase tracking-wider"
                                    style="font-size: 0.7rem;">Tipe Komoditas</label>
                                <div class="dropdown">
                                    <button class="btn custom-dropdown-btn fw-semibold shadow-sm dropdown-toggle"
                                        type="button" id="dropdownTypeBtn" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span id="selected-type-text">
                                            {{ $product->type == 'jasa' ? '⚡ Jasa / Karya Kreatif' : '📦 Barang (Fisik & Stok)' }}
                                        </span>
                                    </button>
                                    <div class="dropdown-menu custom-dropdown-menu" aria-labelledby="dropdownTypeBtn">
                                        <div class="custom-dropdown-item"
                                            onclick="selectType('barang', '📦 Barang (Fisik & Stok)')">📦 Barang (Fisik &
                                            Stok)</div>
                                        <div class="custom-dropdown-item"
                                            onclick="selectType('jasa', '⚡ Jasa / Karya Kreatif')">⚡ Jasa / Karya Kreatif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary small text-uppercase tracking-wider"
                                    style="font-size: 0.7rem;">Jurusan Penanggung Jawab</label>
                                <div class="dropdown">
                                    <button class="btn custom-dropdown-btn fw-semibold shadow-sm dropdown-toggle"
                                        type="button" id="dropdownDeptBtn" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span id="selected-dept-text">
                                            @php $currentDeptName = 'Pilih Jurusan'; @endphp
                                            @foreach($departments as $dept)
                                                @if($product->department_id == $dept->id)
                                                    @php $currentDeptName = $dept->name; @endphp
                                                @endif
                                            @endforeach
                                            {{ $currentDeptName }}
                                        </span>
                                    </button>
                                    <div class="dropdown-menu custom-dropdown-menu" aria-labelledby="dropdownDeptBtn">
                                        @foreach($departments as $dept)
                                            <div class="custom-dropdown-item"
                                                onclick="selectDept('{{ $dept->id }}', '{{ $dept->name }}')">{{ $dept->name }}
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary small text-uppercase tracking-wider"
                                    style="font-size: 0.7rem;">Harga Jual</label>
                                <div class="input-group custom-input-group shadow-sm">
                                    <span class="input-group-text custom-input-group-text text-muted small">Rp</span>
                                    <input type="number" name="price" class="form-control fw-bold text-dark fs-5"
                                        value="{{ old('price', $product->price) }}" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-secondary small text-uppercase tracking-wider"
                                    style="font-size: 0.7rem;">Stok Item</label>
                                <input type="number" name="stock" class="form-control fw-bold shadow-sm"
                                    value="{{ old('stock', $product->stock) }}" placeholder="Kosongkan jika jasa">
                            </div>

                            <div class="p-3 rounded-4 d-flex justify-content-between align-items-center shadow-sm"
                                style="background: rgba(255,255,255,0.4); border: 1px solid rgba(255,255,255,0.5);">
                                <label class="form-check-label fw-bold text-dark small m-0" style="font-size: 0.75rem;"
                                    for="isActiveSwitch">PUBLIKASIKAN KATALOG</label>
                                <div class="form-check form-switch m-0">
                                    <input type="checkbox" name="is_active" class="form-check-input"
                                        style="width: 2.6em; height: 1.3em; cursor: pointer;" id="isActiveSwitch" value="1"
                                        {{ $product->is_active ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>

                        <div class="card luxury-card p-4">
                            <h6 class="fw-bold text-dark mb-3 text-uppercase tracking-wider pb-2"
                                style="font-size: 0.8rem;">Media Visual</h6>

                            @if($product->image)
                                <div class="mb-4 position-relative overflow-hidden rounded-4 shadow-md"
                                    style="border: 3px solid rgba(255,255,255,0.8);">
                                    <img src="{{ asset('storage/' . $product->image) }}" class="w-100"
                                        style="height: 170px; object-fit: cover;" alt="Current Image">
                                    <span
                                        class="position-absolute bottom-0 start-0 w-100 text-center py-1 small text-white fw-bold"
                                        style="background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px);">Gambar
                                        Aktif</span>
                                </div>
                            @endif

                            <div class="p-4 border-2 border-dashed rounded-4 text-center"
                                style="background: rgba(255,255,255,0.3); border-color: rgba(148, 163, 184, 0.4);">
                                <i class="bi bi-cloud-arrow-up text-muted fs-2 mb-2 d-block"></i>
                                <span class="small fw-bold text-secondary d-block mb-3">Ganti atau Unggah Foto</span>
                                <input type="file" name="image"
                                    class="form-control form-control-sm border-0 shadow-none bg-white p-2"
                                    style="border-radius: 10px;">
                            </div>
                        </div>

                        <div class="d-grid gap-3">
                            <button type="submit" class="btn btn-gradient-primary btn-lg shadow-md">
                                <i class="bi bi-check2-all me-2"></i> PERBARUI SEKARANG
                            </button>
                            <a href="{{ route('admin.products.index') }}"
                                class="btn btn-link text-decoration-none text-muted fw-bold small text-center py-2"
                                style="font-size: 0.85rem;">
                                Batalkan Perubahan
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        function selectType(value, text) {
            document.getElementById('hidden_type').value = value;
            document.getElementById('selected-type-text').innerText = text;
        }

        function selectDept(id, name) {
            document.getElementById('hidden_department_id').value = id;
            document.getElementById('selected-dept-text').innerText = name;
        }
    </script>
@endsection