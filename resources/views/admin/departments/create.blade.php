@extends('layouts.admin')

@section('admin_content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

<style>
    .admin-form-wrapper {
        font-family: 'Inter', sans-serif;
        -webkit-font-smoothing: antialiased;
        color: #1e293b;
        background: linear-gradient(135deg, #e0f2fe 0%, #93c5fd 100%);
        
        margin-top: 0 !important;      
        margin-bottom: 0 !important;   
        padding: 2.5rem;               
        border-radius: 24px;
        box-shadow: inset 0 0 40px rgba(0, 0, 0, 0.02);
        
        min-height: 100%;             
        box-sizing: border-box;
    }

    .form-heading {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #0f172a;
        letter-spacing: -0.5px;
    }

    .form-subheading {
        color: #000000 !important;
        font-weight: 500;
        opacity: 0.85;
    }

    /* Premium Form Card Layout */
    .premium-form-card {
        border: 1px solid rgba(255, 255, 255, 0.7);
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
    }

    /* Input Styling Upgrades */
    .premium-input-group {
        position: relative;
    }

    .premium-input-group i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        font-size: 1.1rem;
        transition: color 0.3s ease;
        z-index: 4;
    }

    .premium-input-group .form-control {
        padding-left: 2.8rem !important;
        padding-top: 0.75rem;
        padding-bottom: 0.75rem;
        border-radius: 12px;
        border: 1.5px solid #cbd5e1;
        font-size: 0.95rem;
        font-weight: 500;
        color: #334155;
        background-color: rgba(255, 255, 255, 0.9);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Khusus Textarea agar Icon Tetap Berada di Atas */
    .premium-input-group.textarea-group i {
        top: 1.2rem;
        transform: none;
    }
    
    .premium-input-group .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15);
        background-color: #ffffff;
    }

    .premium-input-group .form-control:focus + i {
        color: #2563eb;
    }

    /* Custom File Input Theme */
    .premium-file-input {
        border-radius: 12px;
        border: 2px dashed #cbd5e1;
        padding: 1.5rem !important;
        background: rgba(248, 250, 252, 0.6);
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .premium-file-input:hover {
        border-color: #3b82f6;
        background: rgba(239, 246, 255, 0.8);
    }

    /* Interactive Button Premium */
    .btn-premium-save {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
        color: white;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.92rem;
        letter-spacing: 0.2px;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .btn-premium-save:hover {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
    }

    .btn-premium-cancel {
        font-family: 'Plus Jakarta Sans', sans-serif;
        border: 1.5px solid #94a3b8;
        color: #64748b;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.92rem;
        transition: all 0.25s ease;
    }

    .btn-premium-cancel:hover {
        background-color: #f1f5f9;
        color: #334155;
        border-color: #64748b;
        transform: translateY(-1px);
    }
</style>

<div class="admin-form-wrapper container-fluid">
    <div class="mb-5">
        <h2 class="fw-bold form-heading mb-1">
            <i class="bi bi-plus-circle-fill text-success me-2"></i>Tambah Jurusan Baru
        </h2>
        <p class="form-subheading small mb-0">Tambahkan rumpun kompetensi keahlian baru untuk operasional Teaching Factory.</p>
    </div>

    <div class="card premium-form-card shadow-lg p-4 p-md-5 mb-3" style="max-width: 750px;">
        <form action="{{ route('admin.departments.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-4">
                <label class="form-label fw-bold text-dark mb-2" style="font-size: 0.95rem;">Nama Jurusan <span class="text-danger">*</span></label>
                <div class="premium-input-group">
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: RPL atau Rekayasa Perangkat Lunak" value="{{ old('name') }}" required>
                    <i class="bi bi-building"></i>
                    @error('name') <div class="invalid-feedback fw-semibold mt-2">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold text-dark mb-2" style="font-size: 0.95rem;">Deskripsi Jurusan</label>
                <div class="premium-input-group textarea-group">
                    <textarea name="description" rows="5" class="form-control" placeholder="Tulis deskripsi fokus keahlian, visi, atau cakupan materi kompetensi jurusan di sini...">{{ old('description') }}</textarea>
                    <i class="bi bi-blockquote-left"></i>
                </div>
            </div>

            <div class="mb-5">
                <label class="form-label fw-bold text-dark mb-2" style="font-size: 0.95rem;">Logo / Gambar Representatif</label>
                <div class="premium-input-group">
                    <input type="file" name="logo" class="form-control premium-file-input @error('logo') is-invalid @enderror">
                    @error('logo') <div class="invalid-feedback fw-semibold mt-2">{{ $message }}</div> @enderror
                </div>
                <div class="d-flex align-items-center gap-1.5 mt-2 text-muted ps-1">
                    <i class="bi bi-info-circle-fill small text-primary me-1"></i>
                    <small style="font-size: 0.82rem; font-weight: 500;">Format file valid: <strong>PNG, JPG, JPEG</strong> dengan ukuran maksimal <strong>2MB</strong>.</small>
                </div>
            </div>

            <hr class="border-secondary opacity-10 mb-4">

            <div class="d-flex gap-3 justify-content-start">
                <button type="submit" class="btn btn-premium-save px-4 py-2.5 d-inline-flex align-items-center gap-2">
                    <i class="bi bi-cloud-arrow-up-fill fs-6"></i> Simpan Data Jurusan
                </button>
                <a href="{{ route('admin.departments.index') }}" class="btn btn-premium-cancel px-4 py-2.5 d-inline-flex align-items-center justify-content-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection