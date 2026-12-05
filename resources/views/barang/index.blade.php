@extends('layouts.app')

@section('title', 'Data Barang & Stok — Toko Sinar Mart')
@section('page_title', 'Data Barang & Pemantauan Stok')

@section('content')
<style>
    :root {
        --brand-teal: #0F766E;
        --brand-emerald: #059669;
        --brand-teal-deep: #115E59;
        --brand-teal-soft: #F0FDFA;
        --brand-teal-border: #CCFBF1;
    }

    .barang-card {
        background-color: #ffffff;
        border: 1px solid #E2ECEA !important;
        border-radius: 18px !important;
        box-shadow: 0 8px 24px rgba(15, 118, 110, 0.05) !important;
    }

    .alert-stok-soft {
        background-color: #FFFBEB;
        border: 1px solid #FDE68A;
        color: #92400E;
        border-radius: 16px;
    }

    .search-input-soft {
        border-radius: 11px !important;
        border-color: #D8E6E3 !important;
        background-color: #F9FCFB !important;
        padding: 0.45rem 0.8rem !important;
    }

    .search-input-soft:focus {
        background-color: #ffffff !important;
        border-color: var(--brand-emerald) !important;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.14) !important;
    }

    .btn-search-teal {
        background-color: var(--brand-teal-soft);
        color: var(--brand-teal);
        border: 1px solid #99F6E4;
        border-radius: 11px !important;
        padding: 0.45rem 0.8rem !important;
        transition: all 0.15s ease;
    }

    .btn-search-teal:hover,
    .btn-search-teal:focus {
        background: linear-gradient(135deg, var(--brand-teal), var(--brand-emerald));
        color: #ffffff;
        border-color: transparent;
    }

    .btn-restok-teal {
        background-color: var(--brand-teal-soft);
        color: var(--brand-teal-deep);
        border: 1px solid #99F6E4;
        border-radius: 11px !important;
        padding: 0.48rem 0.9rem !important;
        font-weight: 600;
        transition: all 0.15s ease;
    }

    .btn-restok-teal:hover,
    .btn-restok-teal:focus {
        background-color: #CCFBF1;
        color: #0F172A;
        border-color: #5EEAD4;
    }

    .btn-tambah-teal {
        background: linear-gradient(135deg, var(--brand-teal), var(--brand-emerald));
        color: #ffffff;
        border: none;
        border-radius: 11px !important;
        padding: 0.48rem 0.95rem !important;
        font-weight: 600;
        box-shadow: 0 6px 14px rgba(15, 118, 110, 0.22);
        transition: all 0.15s ease;
    }

    .btn-tambah-teal:hover,
    .btn-tambah-teal:focus {
        color: #ffffff;
        filter: brightness(1.05);
        transform: translateY(-1px);
    }

    .barang-table-shell {
        border: 1px solid #E2ECEA;
        border-radius: 15px;
        overflow: hidden;
    }

    .barang-table-shell .table thead th {
        background-color: var(--brand-teal-soft) !important;
        color: var(--brand-teal-deep) !important;
        border-bottom: 1px solid var(--brand-teal-border) !important;
        font-weight: 700;
        padding: 0.8rem 0.9rem;
        white-space: nowrap;
    }

    .barang-table-shell .table tbody td {
        padding: 0.8rem 0.9rem;
        border-color: #EEF4F3 !important;
    }

    .row-menipis {
        background-color: #FFFBEB !important;
    }

    .badge-stok-aman {
        background-color: #D1FAE5 !important;
        color: #065F46 !important;
        border-radius: 999px;
        padding: 0.35em 0.65em;
        font-weight: 700;
    }

    .badge-stok-kritis {
        background-color: #FEE2E2 !important;
        color: #B91C1C !important;
        border-radius: 999px;
        padding: 0.35em 0.65em;
        font-weight: 700;
    }

    .badge-status-aktif {
        background-color: #CCFBF1 !important;
        color: #115E59 !important;
        border-radius: 999px;
        padding: 0.35em 0.65em;
        font-weight: 700;
    }

    .badge-status-nonaktif {
        background-color: #F1F5F9 !important;
        color: #475569 !important;
        border-radius: 999px;
        padding: 0.35em 0.65em;
        font-weight: 700;
    }

    .btn-aksi-ubah {
        background-color: #F8FAFC;
        color: #334155;
        border: 1px solid #CBD5E1;
        border-radius: 9px !important;
        font-weight: 600;
        transition: all 0.15s ease;
    }

    .btn-aksi-ubah:hover {
        background-color: var(--brand-teal-soft);
        color: var(--brand-teal-deep);
        border-color: #99F6E4;
    }

    .btn-aksi-nonaktif {
        background-color: #FEF2F2;
        color: #DC2626;
        border: 1px solid #FECACA;
        border-radius: 9px !important;
        font-weight: 600;
        transition: all 0.15s ease;
    }

    .btn-aksi-nonaktif:hover {
        background-color: #DC2626;
        color: #ffffff;
        border-color: #DC2626;
    }
</style>

@if ($jumlahMenipis > 0)
    <div class="alert alert-stok-soft d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 px-3 py-3">
        <div class="small">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            <strong>Peringatan Stok Menipis:</strong> Terdapat <strong>{{ $jumlahMenipis }}</strong> barang aktif dengan stok di bawah batas minimum.
        </div>
        @if (request('filter') !== 'menipis')
            <a href="{{ route('barang.index', ['filter' => 'menipis']) }}" class="btn btn-sm btn-warning rounded-3 fw-semibold">
                Lihat Stok Menipis
            </a>
        @else
            <a href="{{ route('barang.index') }}" class="btn btn-sm btn-outline-dark rounded-3">
                Tampilkan Semua
            </a>
        @endif
    </div>
@endif

<div class="card card-clean barang-card">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <form action="{{ route('barang.index') }}" method="GET" class="d-flex gap-2" style="max-width: 350px; width: 100%;">
                @if (request('filter'))
                    <input type="hidden" name="filter" value="{{ request('filter') }}">
                @endif
                <input type="text" name="cari" value="{{ request('cari') }}" class="form-control form-control-sm search-input-soft" placeholder="Cari kode / nama barang...">
                <button type="submit" class="btn btn-sm btn-search-teal"><i class="bi bi-search"></i></button>
            </form>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('restok.create') }}" class="btn btn-sm btn-restok-teal">
                    <i class="bi bi-cart-plus me-1"></i> Pesanan Restok
                </a>
                <a href="{{ route('barang.create') }}" class="btn btn-sm btn-tambah-teal">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Barang
                </a>
            </div>
        </div>

        <div class="barang-table-shell">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="small">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th class="text-end">Harga Beli</th>
                            <th class="text-end">Harga Jual</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Stok Min.</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse ($barangs as $item)
                            @php $menipis = $item->isStokMenipis(); @endphp
                            <tr class="{{ $menipis ? 'row-menipis' : '' }}">
                                <td class="fw-semibold">{{ $item->kode }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $item->nama }}</div>
                                    <small class="text-muted">Satuan: {{ $item->satuan }}</small>
                                </td>
                                <td>{{ $item->kategori ?? '-' }}</td>
                                <td class="text-end text-secondary">Rp{{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                                <td class="text-end fw-bold text-dark">Rp{{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $menipis ? 'badge-stok-kritis' : 'badge-stok-aman' }}">
                                        {{ $item->stok }}
                                    </span>
                                </td>
                                <td class="text-center text-muted fw-medium">{{ $item->stok_minimum }}</td>
                                <td class="text-center">
                                    @if ($item->aktif)
                                        <span class="badge badge-status-aktif">Aktif</span>
                                    @else
                                        <span class="badge badge-status-nonaktif">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('barang.edit', $item->id) }}" class="btn btn-sm btn-aksi-ubah">
                                        <i class="bi bi-pencil"></i> Ubah
                                    </a>
                                    @if ($item->aktif)
                                        <form action="{{ route('barang.nonaktifkan', $item->id) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Nonaktifkan barang {{ $item->kode }}? Data tidak akan dihapus.')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-aksi-nonaktif">
                                                Nonaktifkan
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">Belum ada data barang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection