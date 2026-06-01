@extends('layouts.admin')

@section('admin_content')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet">

    <style>
        .admin-tefa-wrapper {
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            color: #1e293b;
            /* GRADASI CONTAINER UTAMA */
            background: linear-gradient(135deg, #e0f2fe 0%, #93c5fd 100%);

            /* UPDATED: Full height & No border radius */
            margin-top: 0;
            min-height: 100vh;
            padding: 3.5rem 2.5rem;
            border-radius: 0;

            box-shadow: inset 0 0 40px rgba(0, 0, 0, 0.02);
            /* Memastikan konten tetap terlihat jika layar lebih kecil */
            overflow-y: auto;
        }

        .admin-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #0f172a;
            letter-spacing: -0.5px;
        }

        .admin-subheading {
            color: #000000 !important;
            font-weight: 500;
            opacity: 0.85;
        }

        /* Form Card Styling */
        .settings-card {
            border: none;
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.06);
        }

        .section-divider {
            background-color: #f8fafc;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 700;
            color: #2f55d4;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        /* Input Styling */
        .form-label {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.88rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            padding: 0.75rem 1rem;
            font-size: 0.92rem;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: #2f55d4;
            box-shadow: 0 0 0 4px rgba(47, 85, 212, 0.1);
            background-color: #fff;
        }

        /* Action Button */
        .btn-save {
            background: #2f55d4;
            border: none;
            padding: 0.8rem 2.5rem;
            border-radius: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .btn-save:hover {
            background: #1e3c96;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(47, 85, 212, 0.25);
        }
    </style>

    <div class="admin-tefa-wrapper container-fluid">
        <div class="row mb-5">
            <div class="col-lg-8">
                <h2 class="fw-bold admin-heading mb-1">
                    <i class="bi bi-gear-fill me-2 text-primary"></i>Pengaturan Sistem
                </h2>
                <p class="admin-subheading small mb-0">Kelola konfigurasi identitas visual dan informasi publik Teaching
                    Factory.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="card settings-card p-4 p-md-5">
                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf

                        <div class="section-divider">
                            <i class="bi bi-info-circle-fill text-primary"></i>
                            <h5 class="section-title">Identitas Sekolah</h5>
                        </div>
                        <div class="mb-5 px-md-2">
                            <label class="form-label">Nama Instansi Sekolah</label>
                            <input type="text" name="school_name" class="form-control"
                                placeholder="Contoh: SMK Negeri 1 Denpasar"
                                value="{{ old('school_name', $setting->school_name) }}" required>
                        </div>

                        <div class="section-divider">
                            <i class="bi bi-window-sidebar text-primary"></i>
                            <h5 class="section-title">Tampilan Banner Utama (Hero)</h5>
                        </div>
                        <div class="px-md-2 mb-5">
                            <div class="mb-4">
                                <label class="form-label">Judul Banner Utama</label>
                                <input type="text" name="hero_title" class="form-control"
                                    placeholder="Masukkan judul menarik..."
                                    value="{{ old('hero_title', $setting->hero_title) }}" required>
                            </div>
                            <div class="mb-0">
                                <label class="form-label">Sub-judul / Keterangan Banner</label>
                                <textarea name="hero_subtitle" rows="3" class="form-control"
                                    placeholder="Tuliskan deskripsi singkat banner..."
                                    required>{{ old('hero_subtitle', $setting->hero_subtitle) }}</textarea>
                            </div>
                        </div>

                        <div class="section-divider">
                            <i class="bi bi-whatsapp text-primary"></i>
                            <h5 class="section-title">Gerbang Layanan Pelanggan (CS)</h5>
                        </div>
                        <div class="px-md-2">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Label Nama Tombol CS</label>
                                    <input type="text" name="customer_service_name" class="form-control"
                                        placeholder="Contoh: Hubungi Admin"
                                        value="{{ old('customer_service_name', $setting->customer_service_name) }}"
                                        required>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Nomor WhatsApp Utama</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"
                                            style="border-radius: 10px 0 0 10px; border: 1.5px solid #e2e8f0; color: #64748b; font-weight: 600;">+</span>
                                        <input type="text" name="customer_service_whatsapp"
                                            class="form-control border-start-0" style="border-radius: 0 10px 10px 0;"
                                            value="{{ old('customer_service_whatsapp', $setting->customer_service_whatsapp) }}"
                                            placeholder="6281234567890" required>
                                    </div>
                                    <small class="text-muted mt-2 d-block" style="font-size: 0.75rem;">
                                        <i class="bi bi-info-circle me-1"></i> Gunakan kode negara (62) tanpa tanda +
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 pt-4 border-top d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary btn-save shadow-sm">
                                <i class="bi bi-check2-all me-2"></i> Simpan Konfigurasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-xl-4 d-flex justify-content-xl-start">
                <div class="card border-0 shadow-sm p-4 w-100"
                    style="border-radius: 20px; background: rgba(255, 255, 255, 0.4); backdrop-filter: blur(10px); max-width: 360px; height: fit-content;">
                    <h6 class="fw-bold text-dark mb-3" style="font-family: 'Plus Jakarta Sans', sans-serif;">Info Pengaturan
                    </h6>
                    <p class="small text-dark mb-4"
                        style="line-height: 1.6; opacity: 0.9; font-weight: 500; color: #000000 !important;">
                        Perubahan yang Anda simpan di sini akan langsung berdampak pada tampilan halaman depan (Landing
                        Page). Pastikan nomor WhatsApp aktif untuk menerima pesanan dari pelanggan.
                    </p>
                    <div class="bg-white p-3 rounded-4 shadow-sm">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-3 text-primary">
                                <i class="bi bi-shield-check fs-4"></i>
                            </div>
                            <div>
                                <span class="d-block fw-bold text-dark small">Keamanan Data</span>
                                <span class="d-block text-muted" style="font-size: 0.7rem;">Enkripsi SSL Aktif</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection