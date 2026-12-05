@extends('layouts.app')

@section('title', 'Dashboard Pemilik — Toko Sinar Mart')
@section('page_title', 'Dashboard Pemilik')

@section('content')
<style>
    :root {
        --brand-teal: #0F766E;
        --brand-emerald: #059669;
        --brand-teal-deep: #115E59;
        --brand-teal-soft: #F0FDFA;
        --brand-teal-border: #CCFBF1;
    }

    .owner-surface-card {
        background-color: #ffffff;
        border: 1px solid #E2ECEA !important;
        border-radius: 18px !important;
        box-shadow: 0 8px 24px rgba(15, 118, 110, 0.05) !important;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .owner-surface-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(15, 118, 110, 0.08) !important;
    }

    .metric-teal {
        color: var(--brand-teal) !important;
    }

    .metric-emerald {
        color: var(--brand-emerald) !important;
    }

    .btn-action-teal {
        background-color: var(--brand-teal-soft);
        color: var(--brand-teal);
        border: 1px solid #99F6E4;
        border-radius: 10px;
        font-weight: 600;
        padding: 0.4rem 0.9rem;
        transition: all 0.15s ease;
    }

    .btn-action-teal:hover,
    .btn-action-teal:focus {
        background: linear-gradient(135deg, var(--brand-teal), var(--brand-emerald));
        color: #ffffff;
        border-color: transparent;
    }

    .stock-table-shell {
        border: 1px solid #E2ECEA;
        border-radius: 14px;
        overflow: hidden;
    }

    .stock-table-shell .table thead th {
        background-color: var(--brand-teal-soft) !important;
        color: var(--brand-teal-deep) !important;
        border-bottom: 1px solid var(--brand-teal-border) !important;
        font-weight: 700;
        padding: 0.75rem 1rem;
    }

    .stock-table-shell .table tbody td {
        padding: 0.75rem 1rem;
        border-color: #EEF4F3 !important;
    }

    .badge-stok-menipis {
        background-color: #FEE2E2 !important;
        color: #B91C1C !important;
        border-radius: 999px;
        padding: 0.35em 0.65em;
        font-weight: 700;
    }
</style>

<div class="row g-3 g-md-4 mb-4">
    <div class="col-sm-6 col-xl-4">
        <div class="card card-clean owner-surface-card h-100">
            <div class="card-body p-4">
                <div class="text-muted small fw-medium">Penjualan Valid</div>
                <div class="fs-4 fw-bold metric-teal mt-1">
                    Rp{{ number_format($penjualanValid, 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="card card-clean owner-surface-card h-100">
            <div class="card-body p-4">
                <div class="text-muted small fw-medium">Barang Aktif / Stok Menipis</div>
                <div class="fs-4 fw-bold mt-1">
                    {{ $totalBarangAktif }}
                    <span class="fs-6 fw-semibold text-danger">/ {{ $stokMenipis }} menipis</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="card card-clean owner-surface-card h-100">
            <div class="card-body p-4">
                <div class="text-muted small fw-medium">Transaksi Diduga Duplikat</div>
                <div class="fs-4 fw-bold {{ $transaksiDidugaDuplikat > 0 ? 'text-danger' : 'metric-emerald' }} mt-1">
                    {{ $transaksiDidugaDuplikat }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6">
        <div class="card card-clean owner-surface-card h-100">
            <div class="card-body p-4 d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="text-muted small fw-medium">Penerimaan Menunggu Verifikasi</div>
                    <div class="fs-4 fw-bold text-warning mt-1">{{ $menungguVerifikasiPenerimaan }}</div>
                </div>
                <a href="{{ route('penerimaan.index') }}" class="btn btn-sm btn-action-teal">Verifikasi</a>
            </div>
        </div>
    </div>

    <div class="col-sm-6">
        <div class="card card-clean owner-surface-card h-100">
            <div class="card-body p-4 d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="text-muted small fw-medium">Retur Menunggu Persetujuan</div>
                    <div class="fs-4 fw-bold text-warning mt-1">{{ $menungguPersetujuanRetur }}</div>
                </div>
                <a href="{{ route('retur.index') }}" class="btn btn-sm btn-action-teal">Tinjau Retur</a>
            </div>
        </div>
    </div>
</div>

<div class="card card-clean owner-surface-card">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3">Daftar Barang Stok Menipis</h6>
        <div class="stock-table-shell">
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0 small">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th class="text-center">Stok Saat Ini</th>
                            <th class="text-center">Batas Minimum</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarMenipis as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item->kode }}</td>
                                <td>{{ $item->nama }}</td>
                                <td class="text-center">
                                    <span class="badge badge-stok-menipis">{{ $item->stok }}</span>
                                </td>
                                <td class="text-center text-muted fw-medium">{{ $item->stok_minimum }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Tidak ada barang dengan stok menipis.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection