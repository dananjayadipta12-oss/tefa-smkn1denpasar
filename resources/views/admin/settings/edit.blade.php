@extends('layouts.admin')

@section('admin_content')
<div class="mb-4">
    <h2 class="fw-bold text-dark"><i class="bi bi-gear text-success me-2"></i>Pengaturan Sistem Website</h2>
    <p class="text-muted">Kelola konfigurasi teks identitas visual pasar digital serta gerbang informasi sekolah.</p>
</div>

<div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 12px; max-width: 800px;">
    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        <h5 class="fw-bold text-success border-bottom pb-2 mb-3"><i class="bi bi-info-circle me-1"></i>Identitas Sekolah</h5>
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Instansi Sekolah</label>
            <input type="text" name="school_name" class="form-control" value="{{ old('school_name', $setting->school_name) }}" required>
        </div>

        <h5 class="fw-bold text-success border-bottom pb-2 mb-3 mt-4"><i class="bi bi-window-sidebar me-1"></i>Tampilan Banner Depan (Hero)</h5>
        <div class="mb-3">
            <label class="form-label fw-semibold">Judul Banner Utama (Hero Title)</label>
            <input type="text" name="hero_title" class="form-control" value="{{ old('hero_title', $setting->hero_title) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Sub-judul Keterangan Banner</label>
            <textarea name="hero_subtitle" rows="3" class="form-control" required>{{ old('hero_subtitle', $setting->hero_subtitle) }}</textarea>
        </div>

        <h5 class="fw-bold text-success border-bottom pb-2 mb-3 mt-4"><i class="bi bi-whatsapp me-1"></i>Pusat Bantuan Utama (Customer Service)</h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Label Nama Tombol CS</label>
                <input type="text" name="customer_service_name" class="form-control" value="{{ old('customer_service_name', $setting->customer_service_name) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Nomor WhatsApp CS Utama</label>
                <input type="text" name="customer_service_whatsapp" class="form-control" value="{{ old('customer_service_whatsapp', $setting->customer_service_whatsapp) }}" placeholder="Contoh: 6281234567890" required>
                <small class="text-muted">Wajib diawali kode negara tanpa tanda tambah, contoh: 6281xxx</small>
            </div>
        </div>

        <div class="mt-4 border-top pt-3">
            <button type="submit" class="btn btn-success px-5 fw-bold shadow-sm">Simpan Perubahan Konfigurasi</button>
        </div>
    </form>
</div>
@endsection