@extends('layouts.admin')

@section('admin_content')
<style>
    /* --- GLOBAL & CARD PRESTIGE --- */
    .form-premium .card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid rgba(226, 232, 240, 0.8);
        box-shadow: 0 4px 20px -2px rgba(148, 163, 184, 0.06), 0 2px 8px -1px rgba(148, 163, 184, 0.04) !important;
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

    /* Info Badge Logo Saat Ini */
    .current-logo-card {
        background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
        border: 1px dashed #cbd5e1;
        border-radius: 16px;
        padding: 1.5rem;
        text-align: center;
    }

    .logo-preview-frame {
        background: #ffffff;
        padding: 8px;
        border-radius: 12px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        display: inline-block;
    }

    /* --- PREMIUM INTERACTIVE BUTTONS DESIGN --- */
    .btn-gradient-update {
        background: linear-gradient(135deg, #0d9488 0%, #10b981 100%);
        color: #ffffff;
        border: none;
        border-radius: 14px;
        padding: 0.85rem 2.25rem;
        font-weight: 600;
        box-shadow: 0 4px 14px rgba(13, 148, 136, 0.3);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), 
                    box-shadow 0.3s ease, 
                    filter 0.25s ease;
    }

    /* Efek Gerak Melonjak Naik & Warna Berpendar saat Di-hover */
    .btn-gradient-update:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 22px rgba(13, 148, 136, 0.45);
        color: #ffffff;
        filter: brightness(1.06);
    }

    .btn-gradient-update:active {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(13, 148, 136, 0.2);
    }

    .btn-outline-custom {
        border: 1px solid #cbd5e1;
        color: #475569;
        background-color: #ffffff;
        border-radius: 14px;
        padding: 0.85rem 2rem;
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
                    border-color 0.25s ease, 
                    color 0.25s ease;
    }

    /* Efek Pengisi Warna Gradasi dari Dasar ketika Disentuh */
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
    }
</style>

<div class="form-premium">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="fw-bold text-slate-800 m-0" style="color: #1e293b; letter-spacing: -0.5px;">
                <i class="bi bi-pencil-square text-teal-600 me-2" style="color: #0d9488;"></i>Edit Data Jurusan
            </h3>
            <p class="text-muted small m-0 mt-1">Perbarui detail profil, deskripsi teknis, dan identitas visual jurusan TeFa.</p>
        </div>
        <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-custom py-2 px-3 fs-7">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <form action="{{ route('admin.departments.update', $department->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row g-4">
            <div class="col-lg-8 d-flex flex-column gap-4">
                <div class="card p-4 d-flex flex-column gap-4">
                    
                    <div>
                        <div class="section-title-box mb-3">
                            <span class="badge p-2 d-flex align-items-center justify-content-center" style="background: rgba(13, 148, 136, 0.15); color: #0f766e; border-radius: 8px; width: 28px; height: 28px; font-weight: 700;">&nbsp;</span>
                            <span class="fw-bold" style="color: #0f766e; font-size: 0.95rem;">Detail Profil Jurusan</span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Jurusan / Program Keahlian <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   placeholder="Contoh: Teknik Audio Video (TAV)" 
                                   value="{{ old('name', $department->name) }}" required>
                            @error('name') 
                                <div class="invalid-feedback mt-2">{{ $message }}</div> 
                            @enderror
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold">Deskripsi Singkat / Kompetensi Keahlian</label>
                            <textarea name="description" rows="6" class="form-control" 
                                      placeholder="Jelaskan fokus kompetensi, ruang lingkap praktik pembelajaran, atau visi dari jurusan ini...">{{ old('description', $department->description) }}</textarea>
                        </div>
                    </div>

                </div>

                <div class="d-flex align-items-center gap-3 mt-1">
                    <button type="submit" class="btn btn-gradient-update flex-grow-1 flex-sm-grow-0">
                        <i class="bi bi-check-circle-fill"></i> Perbarui Data
                    </button>
                    <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-custom flex-grow-1 flex-sm-grow-0">
                        Batal
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card p-4 d-flex flex-column gap-4">
                    <div>
                        <h5 class="fw-bold mb-3 pb-2 border-bottom" style="color: #1e293b; font-size: 1rem; text-transform: uppercase; letter-spacing: 0.5px;">Identitas Visual</h5>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold d-block text-muted mb-2">Logo Saat Ini</label>
                            <div class="current-logo-card">
                                @if($department->logo)
                                    <div class="logo-preview-frame mb-2">
                                        <img src="{{ asset('storage/' . $department->logo) }}" class="img-fluid" style="max-height: 100px; border-radius: 8px;" alt="Logo {{ $department->name }}">
                                    </div>
                                    <div class="small fw-medium text-success"><i class="bi bi-image-fill me-1"></i> Logo Terpasang</div>
                                @else
                                    <div class="py-3 text-muted">
                                        <i class="bi bi-image-alt fs-2 mb-2 d-block text-slate-300"></i>
                                        <span class="small d-block">Belum ada logo diunggah</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold">Ganti Logo / Gambar Baru</label>
                            <div class="p-3 border border-dashed rounded-3 bg-light text-center" style="border-style: dashed !important; border-color: #cbd5e1 !important;">
                                <i class="bi bi-cloud-upload text-muted fs-3 mb-2 d-block"></i>
                                <input type="file" name="logo" class="form-control form-control-sm bg-white @error('logo') is-invalid @enderror">
                            </div>
                            <div class="form-text text-muted mt-2" style="font-size: 0.775rem; line-height: 1.4;">
                                * Biarkan kosong jika tidak ingin mengubah logo utama saat ini.<br>
                                * Disarankan menggunakan format PNG transparan.
                            </div>
                            @error('logo') 
                                <div class="invalid-feedback d-block mt-2">{{ $message }}</div> 
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </form>
</div>
@endsection