@extends('layouts.admin')

@section('admin_content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-dark mb-0"><i class="bi bi-box-seam text-success me-2"></i>Data Katalog Produk & Jasa</h2>
    <a href="{{ route('admin.products.create') }}" class="btn btn-success fw-semibold"><i class="bi bi-plus-lg me-1"></i>Tambah Item</a>
</div>

<div class="card border-0 shadow-sm bg-white" style="border-radius: 12px;">
    <div class="table-responsive p-3">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-secondary">
                <tr>
                    <th>Nama Produk</th>
                    <th>Jurusan</th>
                    <th>Tipe</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th width="150" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="rounded object-fit-cover" style="width: 50px; height: 50px;" alt="">
                            @else
                                <div class="bg-light rounded text-muted text-center d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;"><i class="bi bi-image"></i></div>
                            @endif
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">{{ $product->name }}</h6>
                                <small class="text-muted">WA: {{ $product->whatsapp_number }}</small>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-20 fw-bold">{{ $product->department->name }}</span></td>
                    <td>
                        <span class="badge {{ $product->type == 'barang' ? 'bg-primary' : 'bg-warning text-dark' }} text-capitalize fw-semibold">
                            {{ $product->type }}
                        </span>
                    </td>
                    <td class="fw-bold text-danger">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>{{ $product->type == 'barang' ? $product->stock : 'N/A (Jasa)' }}</td>
                    <td>
                        <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-danger' }} rounded-pill">
                            {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="btn-group gap-1">
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-outline-primary rounded"><i class="bi bi-pencil-square"></i></a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus item katalog ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded"><i class="bi bi-trash3-fill"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">Belum ada produk atau jasa terdaftar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection