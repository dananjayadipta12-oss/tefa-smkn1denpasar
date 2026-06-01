@extends('layouts.admin')

@section('admin_content')
    <style>
        /* --- GLOBAL & CARD PRESTIGE --- */
        .form-premium .card {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 4px 20px -2px rgba(148, 163, 184, 0.06), 0 2px 8px -1px rgba(148, 163, 184, 0.04) !important;
            transition: all 0.3s ease;
        }

        .form-premium .section-title-box {
            background: linear-gradient(135deg, rgba(13, 148, 136, 0.06) 0%, rgba(16, 185, 129, 0.04) 100%);
            border-radius: 12px;
            padding: 0.5rem 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .form-premium .form-label {
            color: #334155;
            font-size: 0.875rem;
            letter-spacing: 0.2px;
        }

        .form-premium .form-control {
            border-color: #e2e8f0;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            font-size: 0.925rem;
            color: #1e293b;
            background-color: #f8fafc;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-premium .form-control:focus {
            background-color: #ffffff;
            border-color: #0d9488;
            box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.12);
        }

        /* Input Dekorasi Prefix Rupiah & WA */
        .form-premium .input-group-text-custom {
            background-color: #edf2f7;
            border: 1px solid #e2e8f0;
            border-radius: 12px 0 0 12px;
            color: #475569;
            font-weight: 600;
            padding: 0.75rem 1rem;
        }

        .form-premium .input-group-text-custom+.form-control {
            border-radius: 0 12px 12px 0;
        }

        /* Sidebar Sticky Area */
        .sticky-sidebar-panel {
            position: sticky;
            top: 1.5rem;
        }

        /* --- BUTTONS WITH HIGH-END TRANSITIONS --- */
        .btn-gradient-submit {
            background: linear-gradient(135deg, #0d9488 0%, #10b981 100%);
            color: #ffffff;
            border: none;
            border-radius: 14px;
            padding: 0.85rem 2rem;
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(13, 148, 136, 0.3);
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease;
        }

        .btn-gradient-submit:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(13, 148, 136, 0.35);
            color: #ffffff;
        }

        .btn-gradient-submit:active {
            transform: translateY(-1px);
        }

        .btn-outline-custom {
            border: 1px solid #cbd5e1;
            color: #475569;
            background-color: #ffffff;
            border-radius: 14px;
            padding: 0.85rem 1.5rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            position: relative;
            z-index: 1;
            overflow: hidden;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1),
                box-shadow 0.3s ease,
                background-color 0.25s ease,
                border-color 0.25s ease,
                color 0.25s ease;
        }

        .btn-outline-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, #0d9488 0%, #10b981 100%);
            opacity: 0;
            z-index: -1;
            transform: scale(0.95);
            transition: opacity 0.25s ease, transform 0.25s ease;
        }

        .btn-outline-custom:hover {
            color: #ffffff !important;
            border-color: transparent;
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(13, 148, 136, 0.25);
        }

        .btn-outline-custom:hover::before {
            opacity: 1;
            transform: scale(1);
        }

        .btn-outline-custom:active {
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(13, 148, 136, 0.15);
            transition: transform 0.08s ease;
        }

        /* --- IMPLEMENTASI CUSTOM SELECT DROPDOWN (SMOOTH & LOOK SIMPEL) --- */
        .custom-select-wrapper {
            position: relative;
            user-select: none;
            width: 100%;
        }

        /* Box Utama Dropdown */
        .custom-select-trigger {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem 1rem;
            font-size: 0.925rem;
            color: #1e293b;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Efek Glow Hijau Toska saat dibuka seperti di gambar referensimu */
        .custom-select-wrapper.open .custom-select-trigger {
            background-color: #ffffff;
            border-color: #0d9488;
            box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.15);
        }

        /* Icon Panah Kebawah */
        .custom-select-arrow {
            font-size: 0.75rem;
            color: #64748b;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .custom-select-wrapper.open .custom-select-arrow {
            transform: rotate(180deg);
            color: #0d9488;
        }

        /* Panel Box Menu List Pilihan (Floating) */
        .custom-options-panel {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 12px 30px -4px rgba(148, 163, 184, 0.16), 0 4px 12px -2px rgba(148, 163, 184, 0.08);
            z-index: 99;
            max-height: 240px;
            overflow-y: auto;

            /* Animasi Smooth Terbuka Fade & Scale */
            opacity: 0;
            visibility: hidden;
            transform: translateY(-8px) scale(0.98);
            transform-origin: top center;
            transition: opacity 0.25s cubic-bezier(0.4, 0, 0.2, 1),
                visibility 0.25s cubic-bezier(0.4, 0, 0.2, 1),
                transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Saat dropdown aktif / terbuka */
        .custom-select-wrapper.open .custom-options-panel {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }

        /* Baris Pilihan Item di Dalam Dropdown */
        .custom-option-item {
            padding: 0.75rem 1rem;
            font-size: 0.925rem;
            color: #334155;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .custom-option-item:hover {
            background-color: #f1f5f9;
            color: #0d9488;
        }

        .custom-option-item.selected {
            background-color: rgba(13, 148, 136, 0.06);
            color: #0d9488;
            font-weight: 600;
        }

        /* Kustomisasi Scrollbar Menu Pilihan */
        .custom-options-panel::-webkit-scrollbar {
            width: 6px;
        }

        .custom-options-panel::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-options-panel::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        /* Form Switch Custom */
        .form-switch .form-check-input {
            width: 2.75em;
            height: 1.5em;
            cursor: pointer;
        }

        .form-switch .form-check-input:checked {
            background-color: #0d9488;
            border-color: #0d9488;
        }

        /* Animasi Transisi Area Stok */
        .stock-transition-wrapper {
            display: grid;
            grid-template-rows: 1fr;
            opacity: 1;
            transform: translateY(0) scale(1);
            transform-origin: top center;
            transition: grid-template-rows 0.4s cubic-bezier(0.4, 0, 0.2, 1),
                opacity 0.3s cubic-bezier(0.4, 0, 0.2, 1),
                transform 0.35s cubic-bezier(0.4, 0, 0.2, 1),
                margin-bottom 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .stock-transition-inner {
            overflow: hidden;
        }

        .stock-transition-wrapper.hide-stock-smooth {
            grid-template-rows: 0fr;
            opacity: 0;
            transform: translateY(-8px) scale(0.97);
            margin-bottom: 0px !important;
            pointer-events: none;
        }
    </style>

    <div class="form-premium">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h3 class="fw-bold text-slate-800 m-0" style="color: #1e293b; letter-spacing: -0.5px;">Tambah Item Produk /
                    Jasa</h3>
                <p class="text-muted small m-0 mt-1">Publikasikan karya kreatif atau barang produksi unit Teaching Factory
                    sekolah Anda.</p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-custom py-2 px-3 fs-7">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-4">

                <div class="col-lg-8 d-flex flex-column gap-4">
                    <div class="card p-4 d-flex flex-column gap-4">

                        <div>
                            <div class="section-title-box mb-3">
                                <span
                                    class="badge bg-teal-dark p-2 d-flex align-items-center justify-content-center text-teal-700"
                                    style="background: rgba(13, 148, 136, 0.15); color: #0f766e; border-radius: 8px; width: 28px; height: 28px; font-weight: 700;">01</span>
                                <span class="fw-bold text-teal-900" style="color: #0f766e; font-size: 0.95rem;">Informasi
                                    Utama</span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Item / Produk / Jasa <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control"
                                    placeholder="Contoh: Jasa Pembuatan Banner Outdoor" value="{{ old('name') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Deskripsi Detail</label>
                                <textarea name="description" rows="5" class="form-control"
                                    placeholder="Jelaskan spesifikasi teknis, keunggulan, ukuran, atau fitur produk secara detail agar pembeli tertarik..."></textarea>
                            </div>
                        </div>

                        <hr class="border-slate-100 my-1" style="border-top: 1px dashed #e2e8f0;">

                        <div>
                            <div class="section-title-box mb-3">
                                <span class="badge p-2 d-flex align-items-center justify-content-center"
                                    style="background: rgba(16, 185, 129, 0.15); color: #065f46; border-radius: 8px; width: 28px; height: 28px; font-weight: 700;">02</span>
                                <span class="fw-bold" style="color: #065f46; font-size: 0.95rem;">Integrasi Transaksi
                                    WhatsApp</span>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Nomor WhatsApp PIC Jual <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text input-group-text-custom"><i
                                                class="bi bi-whatsapp text-success me-1"></i> +</span>
                                        <input type="text" name="whatsapp_number" class="form-control"
                                            placeholder="628123456789" value="628" required>
                                    </div>
                                    <div class="form-text text-muted" style="font-size: 0.75rem;">Gunakan kode negara,
                                        contoh: <strong>62812XXXXXXXX</strong></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Template Pesan Otomatis</label>
                                    <input type="text" name="whatsapp_message" class="form-control"
                                        placeholder="Contoh: Halo Admin TeFa, saya ingin order jasa ini...">
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="d-flex align-items-center gap-3 mt-1">
                        <button type="submit"
                            class="btn btn-gradient-submit px-4 py-3 d-flex align-items-center justify-content-center gap-2 flex-grow-1 flex-sm-grow-0">
                            <i class="bi bi-cloud-arrow-up-fill fs-5"></i> Simpan Katalog Baru
                        </button>
                        <a href="{{ route('admin.products.index') }}"
                            class="btn btn-outline-custom px-5 py-3 text-center flex-grow-1 flex-sm-grow-0">
                            Batal
                        </a>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="sticky-sidebar-panel d-flex flex-column gap-4">

                        <div class="card p-4">
                            <h5 class="fw-bold mb-3 pb-2 border-bottom border-slate-100"
                                style="color: #1e293b; font-size: 1rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                Pengaturan Katalog</h5>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Tipe Komoditas <span
                                        class="text-danger">*</span></label>
                                <div class="custom-select-wrapper" id="wrapperType">
                                    <select name="type" id="typeSelect" class="d-none" required>
                                        <option value="barang">📦 Barang (Fisik & Stok)</option>
                                        <option value="jasa" selected>⚡ Jasa / Karya Kreatif</option>
                                    </select>
                                    <div class="custom-select-trigger">
                                        <span class="trigger-text">⚡ Jasa / Karya Kreatif</span>
                                        <i class="bi bi-chevron-down custom-select-arrow"></i>
                                    </div>
                                    <div class="custom-options-panel">
                                        <div class="custom-option-item" data-value="barang">📦 Barang (Fisik & Stok)</div>
                                        <div class="custom-option-item selected" data-value="jasa">⚡ Jasa / Karya Kreatif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Jurusan Penanggung Jawab <span
                                        class="text-danger">*</span></label>
                                <div class="custom-select-wrapper" id="wrapperDept">
                                    <select name="department_id" id="deptSelect" class="d-none" required>
                                        <option value="">-- Pilih Jurusan --</option>
                                        @foreach($departments as $dept)
                                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="custom-select-trigger">
                                        <span class="trigger-text">-- Pilih Jurusan --</span>
                                        <i class="bi bi-chevron-down custom-select-arrow"></i>
                                    </div>
                                    <div class="custom-options-panel">
                                        <div class="custom-option-item selected" data-value="">-- Pilih Jurusan --</div>
                                        @foreach($departments as $dept)
                                            <div class="custom-option-item" data-value="{{ $dept->id }}">{{ $dept->name }}</div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Harga Jual <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text input-group-text-custom">Rp</span>
                                    <input type="number" name="price" class="form-control fw-bold" value="0" required
                                        style="color: #0f766e;">
                                </div>
                            </div>

                            <div class="stock-transition-wrapper mb-3" id="stockGroup">
                                <div class="stock-transition-inner">
                                    <label class="form-label fw-semibold">Stok Tersedia</label>
                                    <input type="number" name="stock" class="form-control" value="0">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Foto / Gambar Display</label>
                                <div class="p-3 text-center border border-dashed rounded-3 bg-light"
                                    style="border-style: dashed !important; border-color: #cbd5e1 !important;">
                                    <i class="bi bi-image text-muted fs-3 mb-2 d-block"></i>
                                    <input type="file" name="image" class="form-control form-control-sm bg-white">
                                </div>
                            </div>

                            <div class="form-check form-switch py-2 border-top border-light mt-3">
                                <input type="checkbox" name="is_active" class="form-check-input shadow-none"
                                    id="isActiveSwitch" value="1" checked>
                                <label class="form-check-label fw-semibold text-slate-700 ms-2" for="isActiveSwitch"
                                    style="font-size: 0.85rem;">Publish Katalog</label>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </form>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // --- LOGIK ENGINE UNTUK CUSTOM SELECT DROPDOWN ---
            const setups = [
                { wrapperId: 'wrapperType', selectId: 'typeSelect', onChange: toggleStockField },
                { wrapperId: 'wrapperDept', selectId: 'deptSelect', onChange: null }
            ];

            setups.forEach(setup => {
                const wrapper = document.getElementById(setup.wrapperId);
                if (!wrapper) return;

                const trigger = wrapper.querySelector('.custom-select-trigger');
                const triggerText = wrapper.querySelector('.trigger-text');
                const options = wrapper.querySelectorAll('.custom-option-item');
                const realSelect = document.getElementById(setup.selectId);

                trigger.addEventListener('click', function (e) {
                    e.stopPropagation();
                    document.querySelectorAll('.custom-select-wrapper').forEach(w => {
                        if (w !== wrapper) w.classList.remove('open');
                    });
                    wrapper.classList.toggle('open');
                });

                options.forEach(option => {
                    option.addEventListener('click', function (e) {
                        e.stopPropagation();

                        options.forEach(opt => opt.classList.remove('selected'));
                        this.classList.add('selected');

                        const val = this.getAttribute('data-value');
                        triggerText.innerHTML = this.innerHTML;
                        realSelect.value = val;

                        wrapper.classList.remove('open');

                        if (setup.onChange) setup.onChange(val);
                    });
                });
            });

            document.addEventListener('click', function () {
                document.querySelectorAll('.custom-select-wrapper').forEach(w => w.classList.remove('open'));
            });

            // --- LOGIK ANIMASI TRANSISI FIELD STOK ---
            const stockGroup = document.getElementById("stockGroup");

            function toggleStockField(currentValue) {
                const value = currentValue || document.getElementById("typeSelect").value;

                // Hanya mengubah class CSS untuk animasi, tanpa menonaktifkan input
                if (value === "jasa") {
                    stockGroup.classList.add("hide-stock-smooth");
                } else {
                    stockGroup.classList.remove("hide-stock-smooth");
                }
            }

            // Jalankan sekali saat load untuk memastikan status awal benar
            toggleStockField();
        });
    </script>
@endsection