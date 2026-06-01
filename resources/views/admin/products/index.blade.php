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
            color: #334155;
            /* GRADASI BIRU MUDA KE BIRU TUA PADA CONTAINER Halaman */
            background: linear-gradient(135deg, #e0f2fe 0%, #0f172a 100%);
            padding: 2rem;
            border-radius: 24px;
            box-shadow: inset 0 0 40px rgba(0, 0, 0, 0.05);
            min-height: 85vh;
        }

        .admin-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
            /* Mengubah warna teks judul menjadi putih/terang agar kontras dengan background gradasi */
            color: #ffffff;
            letter-spacing: -0.5px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
        }

        .admin-subheading {
            color: #000000 !important;
            font-weight: 500;
        }

        /* Table Styling Overrides */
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
            padding: 1rem 1.25rem !important;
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

        /* Custom Badges */
        .badge-flat {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.4rem 0.75rem;
        }
    </style>

    <div class="admin-tefa-wrapper container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="fw-bold admin-heading mb-1">
                    <i class="bi bi-box-seam text-info me-2"></i>Katalog Produk & Jasa
                </h2>
                <p class="admin-subheading small mb-0">Kelola seluruh komoditas unit produksi Teaching Factory di sini.</p>
            </div>
            <a href="{{ route('admin.products.create') }}"
                class="btn btn-light fw-semibold px-4 py-2.5 shadow-sm d-inline-flex align-items-center gap-2"
                style="border-radius: 10px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 0.9rem; color: #1e3a8a;">
                <i class="bi bi-plus-lg text-primary"></i> Tambah Item Baru
            </a>
        </div>

        <div class="card border-0 shadow-lg bg-white"
            style="border-radius: 16px; overflow: hidden; backdrop-filter: blur(10px);">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 custom-table">
                    <thead class="text-secondary">
                        <tr>
                            <th>Nama Produk / Jasa</th>
                            <th>Jurusan</th>
                            <th>Tipe</th>
                            <th>Harga Jual</th>
                            <th>Stok Fisik</th>
                            <th>Status</th>
                            <th width="120" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}"
                                                class="object-fit-cover shadow-sm border border-light"
                                                style="width: 48px; height: 48px; border-radius: 10px;" alt="{{ $product->name }}">
                                        @else
                                            <div class="bg-slate rounded-3 text-muted text-center d-flex align-items-center justify-content-center border border-light-subtle"
                                                style="width: 48px; height: 48px; background-color: #f1f5f9; border-radius: 10px;">
                                                <i class="bi bi-image fs-5 text-secondary opacity-50"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <h6 class="mb-0 fw-semibold text-dark"
                                                style="font-size: 0.92rem; letter-spacing: -0.1px;">{{ $product->name }}</h6>
                                            <span class="text-muted d-inline-flex align-items-center gap-1"
                                                style="font-size: 0.78rem;">
                                                <i class="bi bi-whatsapp text-success"></i> {{ $product->whatsapp_number }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span
                                        class="badge badge-flat bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-20 rounded-pill">
                                        {{ $product->department->name }}
                                    </span>
                                </td>

                                <td>
                                    @if($product->type == 'barang')
                                        <span
                                            class="badge badge-flat bg-primary bg-opacity-10 text-primary border border-primary border-opacity-10 rounded-pill text-capitalize">
                                            <i class="bi bi-box me-1"></i>{{ $product->type }}
                                        </span>
                                    @else
                                        <span
                                            class="badge badge-flat bg-warning bg-opacity-10 text-warning-emphasis border border-warning border-opacity-20 rounded-pill text-capitalize">
                                            <i class="bi bi-lightning-charge me-1"></i>{{ $product->type }}
                                        </span>
                                    @endif
                                </td>

                                <td class="fw-bold text-dark" style="font-size: 0.92rem;">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if($product->type == 'barang')
                                        @if($product->stock > 0)
                                            <span class="fw-medium text-slate"><i
                                                    class="bi bi-layers me-1.5 opacity-50"></i>{{ $product->stock }} <small
                                                    class="text-muted">Pcs</small></span>
                                        @else
                                            <span class="text-danger fw-semibold small"><i
                                                    class="bi bi-exclamation-circle me-1"></i>Habis</span>
                                        @endif
                                    @else
                                        <span class="text-muted small fw-medium text-uppercase tracking-wider"
                                            style="font-size: 0.72rem;">N/A (Jasa)</span>
                                    @endif
                                </td>

                                <td>
                                    @if($product->is_active)
                                        <span
                                            class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-20 px-2.5 py-1.5 rounded-pill d-inline-flex align-items-center gap-1.5"
                                            style="font-size: 0.72rem; font-weight: 600;">
                                            <span class="p-1 bg-success rounded-circle" style="width:6px; height:6px;"></span> Aktif
                                        </span>
                                    @else
                                        <span
                                            class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-20 px-2.5 py-1.5 rounded-pill d-inline-flex align-items-center gap-1.5"
                                            style="font-size: 0.72rem; font-weight: 600;">
                                            <span class="p-1 bg-danger rounded-circle" style="width:6px; height:6px;"></span>
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-inline-flex gap-1.5">
                                        <a href="{{ route('admin.products.edit', $product->id) }}"
                                            class="btn btn-sm btn-outline-primary btn-action btn-action-edit" title="Edit Item">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus item katalog ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn btn-sm btn-outline-danger btn-action btn-action-delete"
                                                title="Hapus Item">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <div class="py-3">
                                        <i class="bi bi-folder-x display-5 text-secondary opacity-40 mb-2 d-block"></i>
                                        <h6 class="fw-bold mb-1 text-secondary">Belum Ada Item Terdaftar</h6>
                                        <p class="small text-muted mb-0">Klik tombol "Tambah Item Baru" untuk mulai mengisi
                                            katalog.</p>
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