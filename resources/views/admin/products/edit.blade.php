@extends('layouts.admin')

@section('admin_content')
<div class="mb-4">
    <h3 class="fw-bold text-dark"><i class="bi bi-pencil-square text-success me-2"></i>Edit Detail Produk</h3>
</div>

<div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 12px;">
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Nama Item <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Jurusan Penanggung Jawab <span class="text-danger">*</span></label>
                <select name="department_id" class="form-select" required>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ $product->department_id == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Tipe Komoditas <span class="text-danger">*</span></label>
                <select name="type" class="form-select" required>
                    <option value="barang" {{ $product->type == 'barang' ? 'selected' : '' }}>Barang (Memiliki Fisik & Stok)</option>
                    <option value="jasa" {{ $product->type == 'jasa' ? 'selected' : '' }}>Jasa / Karya Kreatif</option>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Harga Jual (Rp) <span class="text-danger">*</span></label>
                <input type="number" name="price" class="form-control" value="{{ old('price', $product->price) }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Stok Item</label>
                <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi Detail</label>
            <textarea name="description" rows="4" class="form-control">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Nomor WhatsApp PIC Jual <span class="text-danger">*</span></label>
                <input type="text" name="whatsapp_number" class="form-control" value="{{ old('whatsapp_number', $product->whatsapp_number) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Template Pesan Otomatis Klik WhatsApp</label>
                <input type="text" name="whatsapp_message" class="form-control" value="{{ old('whatsapp_message', $product->whatsapp_message) }}">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Ubah Foto Display</label>
            @if($product->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $product->image) }}" class="rounded img-thumbnail" style="width: 100px;" alt="">
                </div>
            @endif
            <input type="file" name="image" class="form-control">
        </div>

        <div class="mb-4 form-check form-switch">
            <input type="checkbox" name="is_active" class="form-check-input" id="isActiveSwitch" value="1" {{ $product->is_active ? 'checked' : '' }}>
            <label class="form-check-label fw-medium" for="isActiveSwitch">Tampilkan langsung di katalog publik</label>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success px-5 fw-semibold">Perbarui Katalog</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
        </div>
    </form>
</div>
@endsection