@extends('layouts.admin')

@section('admin_content')
<div class="mb-4">
    <h3 class="fw-bold text-dark"><i class="bi bi-plus-circle text-success me-2"></i>Tambah Jurusan Baru</h3>
</div>

<div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 12px; max-width: 700px;">
    <form action="{{ route('admin.departments.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Jurusan <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: RPL atau Rekayasa Perangkat Lunak" value="{{ old('name') }}" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi Jurusan</label>
            <textarea name="description" rows="4" class="form-control" placeholder="Tulis deskripsi fokus keahlian jurusan di sini...">{{ old('description') }}</textarea>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Logo / Gambar Representatif</label>
            <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror">
            <small class="text-muted">Format: png, jpg, jpeg. Maksimal 2MB.</small>
            @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success px-4 fw-semibold">Simpan Data</button>
            <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
        </div>
    </form>
</div>
@endsection