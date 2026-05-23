@extends('layouts.admin')

@section('admin_content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-dark mb-0"><i class="bi bi-building text-success me-2"></i>Data Kategori Jurusan</h2>
    <a href="{{ route('admin.departments.create') }}" class="btn btn-success fw-semibold"><i class="bi bi-plus-lg me-1"></i>Tambah Jurusan</a>
</div>

<div class="card border-0 shadow-sm bg-white" style="border-radius: 12px;">
    <div class="table-responsive p-3">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-secondary">
                <tr>
                    <th width="80">Logo</th>
                    <th>Nama Jurusan</th>
                    <th>Deskripsi Singkat</th>
                    <th width="180" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($departments as $dept)
                <tr>
                    <td>
                        @if($dept->logo)
                            <img src="{{ asset('storage/' . $dept->logo) }}" class="rounded-circle object-fit-cover" style="width: 45px; height: 45px;" alt="">
                        @else
                            <div class="bg-secondary bg-opacity-20 rounded-circle text-center d-flex align-items-center justify-content-center text-muted fw-bold" style="width: 45px; height: 45px;">
                                {{ substr($dept->name, 0, 2) }}
                            </div>
                        @endif
                    </td>
                    <td class="fw-bold text-dark">{{ $dept->name }}</td>
                    <td class="text-muted text-truncate" style="max-width: 400px;">{{ $dept->description ?? '-' }}</td>
                    <td class="text-center">
                        <div class="btn-group gap-1">
                            <a href="{{ route('admin.departments.edit', $dept->id) }}" class="btn btn-sm btn-outline-primary rounded"><i class="bi bi-pencil-square"></i></a>
                            <form action="{{ route('admin.departments.destroy', $dept->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jurusan ini? Seluruh produk di bawah jurusan ini juga akan otomatis terhapus!')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded"><i class="bi bi-trash3-fill"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-muted">Belum ada entri data jurusan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection