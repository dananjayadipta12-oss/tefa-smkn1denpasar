@extends('layouts.admin')

@section('admin_content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

<style>
    .admin-tefa-wrapper {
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

    /* Table Component Upgrades */
    .custom-table card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
    }

    .custom-table thead {
        background-color: #f8fafc;
        border-bottom: 2px solid #f1f5f9;
    }

    .custom-table th {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.78rem;
        letter-spacing: 0.8px;
        padding: 1.2rem 1.25rem !important;
        color: #64748b;
    }

    .custom-table td {
        padding: 1.1rem 1.25rem !important;
        border-bottom: 1px solid #f1f5f9;
    }

    .table-hover tbody tr:hover {
        background-color: #f8fafc !important;
        transition: background-color 0.2s ease;
    }

    /* Action Buttons Animation */
    .btn-action {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        border-radius: 8px !important;
    }

    .btn-action-edit:hover {
        background-color: #2f55d4 !important;
        color: #ffffff !important;
        border-color: #2f55d4 !important;
        box-shadow: 0 4px 10px rgba(47, 85, 212, 0.2);
    }

    .btn-action-delete:hover {
        background-color: #e11d48 !important;
        color: #ffffff !important;
        border-color: #e11d48 !important;
        box-shadow: 0 4px 10px rgba(225, 29, 72, 0.2);
    }

    /* Avatar placeholder style */
    .avatar-placeholder {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        color: #ffffff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 700;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }
</style>

<div class="admin-tefa-wrapper container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold admin-heading mb-1">
                <i class="bi bi-building text-primary me-2"></i>Data Kategori Jurusan
            </h2>
            <p class="admin-subheading small mb-0">Kelola daftar rumpun keahlian kompetensi siswa Teaching Factory.</p>
        </div>
        <a href="{{ route('admin.departments.create') }}" class="btn btn-primary fw-semibold px-4 py-2.5 shadow-sm d-inline-flex align-items-center gap-2" style="border-radius: 10px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 0.9rem;">
            <i class="bi bi-plus-lg"></i> Tambah Jurusan Baru
        </a>
    </div>

    <div class="card border-0 shadow-lg bg-white" style="border-radius: 16px; overflow: hidden;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 custom-table">
                <thead>
                    <tr>
                        <th width="100" class="text-center">Logo</th>
                        <th>Nama Jurusan</th>
                        <th>Deskripsi Singkat</th>
                        <th width="140" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($departments as $dept)
                    <tr>
                        <td class="text-center">
                            @if($dept->logo)
                                <img src="{{ asset('storage/' . $dept->logo) }}" class="object-fit-cover shadow-sm border border-light" style="width: 44px; height: 44px; border-radius: 10px;" alt="{{ $dept->name }}">
                            @else
                                <div class="avatar-placeholder rounded-3 shadow-sm d-inline-flex align-items-center justify-content-center border border-light" style="width: 44px; height: 44px; border-radius: 10px;">
                                    {{ strtoupper(substr($dept->name, 0, 2)) }}
                                </div>
                            @endif
                        </td>

                        <td>
                            <h6 class="mb-0 fw-bold text-dark" style="font-size: 1rem; letter-spacing: -0.1px;">
                                {{ $dept->name }}
                            </h6>
                        </td>

                        <td>
                            <p class="text-dark mb-0 fw-medium" style="font-size: 0.92rem; max-width: 500px;">
                                @if($dept->description)
                                    {{ $dept->description }}
                                @else
                                    @switch(strtoupper(trim($dept->name)))
                                        @case('RPL')
                                            Rekayasa Perangkat Lunak
                                            @break
                                            
                                        @case('TKJ')
                                            Teknik Komputer dan Jaringan
                                            @break
                                            
                                        @case('DKV')
                                            Desain Komunikasi Visual
                                            @break
                                            
                                        @case('PRF')
                                            Produksi film
                                            @break

                                        @case('DPIB')
                                            Desain Pemodelan dan Informasi Bangunan
                                            @break
                                            
                                        @default
                                            Kategori Program Keahlian
                                    @endswitch
                                @endif
                            </p>
                        </td>

                        <td class="text-center">
                            <div class="d-inline-flex align-items-center gap-2">
                                <a href="{{ route('admin.departments.edit', $dept->id) }}" class="btn btn-sm btn-outline-primary btn-action btn-action-edit" title="Edit Jurusan">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.departments.destroy', $dept->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jurusan ini? Seluruh produk di bawah jurusan ini juga akan otomatis terhapus!')" class="m-0">
                                    @csrf
                                    @method('DELETE') 
                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-action btn-action-delete" title="Hapus Jurusan">
                                        <i class="bi bi-trash3-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <div class="py-3">
                                <i class="bi bi-folder-x display-5 text-secondary opacity-40 mb-2 d-block"></i>
                                <h6 class="fw-bold mb-1 text-secondary">Belum Ada Entri Data Jurusan</h6>
                                <p class="small text-muted mb-0">Klik tombol "Tambah Jurusan Baru" di atas untuk mengisi data rumpun keahlian.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection