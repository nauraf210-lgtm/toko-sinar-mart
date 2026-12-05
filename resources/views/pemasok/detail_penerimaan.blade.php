@extends('layouts.app')

@section('title', 'Detail Penerimaan Barang')

@section('content')
<style>
    :root {
        --brand-teal: #0F766E;
        --brand-emerald: #059669;
        --brand-teal-deep: #115E59;
        --brand-teal-soft: #F0FDFA;
        --brand-teal-border: #CCFBF1;
    }

    .detail-penerimaan-card {
        background-color: #ffffff;
        border: 1px solid #E2ECEA !important;
        border-radius: 18px !important;
        box-shadow: 0 8px 24px rgba(15, 118, 110, 0.05) !important;
    }

    .detail-card-header-soft {
        background-color: var(--brand-teal-soft) !important;
        color: var(--brand-teal-deep) !important;
        border-bottom: 1px solid var(--brand-teal-border) !important;
        border-top-left-radius: 18px !important;
        border-top-right-radius: 18px !important;
        padding: 0.9rem 1.35rem;
    }

    .btn-kembali-list {
        background-color: #ffffff;
        color: #334155;
        border: 1px solid #CBD5E1;
        border-radius: 11px !important;
        font-weight: 600;
        padding: 0.42rem 0.9rem;
        transition: all 0.15s ease;
    }

    .btn-kembali-list:hover,
    .btn-kembali-list:focus {
        background-color: var(--brand-teal-soft);
        color: var(--brand-teal-deep);
        border-color: #99F6E4;
    }

    .summary-box-soft {
        background-color: #F9FCFB;
        border: 1px solid #E6F0EE;
        border-radius: 14px;
        padding: 0.85rem 1rem;
        height: 100%;
    }

    .badge-verif-disetujui {
        background-color: #D1FAE5 !important;
        color: #065F46 !important;
        border-radius: 999px;
        padding: 0.35em 0.7em;
        font-weight: 700;
    }

    .badge-verif-ditolak {
        background-color: #FEE2E2 !important;
        color: #B91C1C !important;
        border-radius: 999px;
        padding: 0.35em 0.7em;
        font-weight: 700;
    }

    .badge-verif-menunggu {
        background-color: #FEF3C7 !important;
        color: #92400E !important;
        border-radius: 999px;
        padding: 0.35em 0.7em;
        font-weight: 700;
    }

    .badge-bayar-tunai {
        background-color: #CCFBF1 !important;
        color: #115E59 !important;
        border-radius: 999px;
        padding: 0.35em 0.7em;
        font-weight: 700;
    }

    .badge-bayar-utang {
        background-color: #F1F5F9 !important;
        color: #475569 !important;
        border-radius: 999px;
        padding: 0.35em 0.7em;
        font-weight: 700;
    }

    .rincian-table-shell {
        border: 1px solid #E2ECEA;
        border-radius: 15px;
        overflow: hidden;
    }

    .rincian-table-shell .table thead th {
        background-color: var(--brand-teal-soft) !important;
        color: var(--brand-teal-deep) !important;
        border-bottom: 1px solid var(--brand-teal-border) !important;
        font-weight: 700;
        padding: 0.78rem 0.85rem;
        white-space: nowrap;
    }

    .rincian-table-shell .table tbody td {
        padding: 0.78rem 0.85rem;
        border-color: #EEF4F3 !important;
    }

    .rincian-table-shell .table-striped > tbody > tr:nth-of-type(odd) > * {
        background-color: #FAFCFB;
        box-shadow: none;
    }

    .qty-baik-emerald {
        color: var(--brand-emerald) !important;
        font-weight: 700;
    }
</style>

<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Detail Penerimaan: {{ $penerimaan->no_faktur }}</h4>
            <p class="text-muted mb-0">
                Pemasok: <strong>{{ $penerimaan->nama_pemasok ?? ($pemasok->nama ?? '-') }}</strong>
            </p>
        </div>
        <a href="{{ route('pemasok.penerimaan.index') }}" class="btn btn-kembali-list btn-sm">
            Kembali ke Daftar Penerimaan
        </a>
    </div>

    <div class="card border-0 detail-penerimaan-card mb-4">
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="summary-box-soft">
                        <div class="text-muted small mb-1">No. Faktur</div>
                        <div class="fw-bold text-dark">{{ $penerimaan->no_faktur }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="summary-box-soft">
                        <div class="text-muted small mb-1">Tanggal Penerimaan</div>
                        <div class="fw-bold text-dark">{{ \Carbon\Carbon::parse($penerimaan->tanggal)->format('d/m/Y') }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="summary-box-soft">
                        <div class="text-muted small mb-1">Status Verifikasi</div>
                        <div>
                            @if ($penerimaan->status_verifikasi === 'disetujui')
                                <span class="badge badge-verif-disetujui">Disetujui</span>
                            @elseif ($penerimaan->status_verifikasi === 'ditolak')
                                <span class="badge badge-verif-ditolak">Ditolak</span>
                            @else
                                <span class="badge badge-verif-menunggu">Menunggu</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="summary-box-soft">
                        <div class="text-muted small mb-1">Status Bayar / Jatuh Tempo</div>
                        <div class="d-flex flex-wrap align-items-center gap-1">
                            <span class="badge {{ $penerimaan->status_bayar === 'tunai' ? 'badge-bayar-tunai' : 'badge-bayar-utang' }}">
                                {{ ucfirst($penerimaan->status_bayar) }}
                            </span>
                            <span class="small text-muted">
                                ({{ $penerimaan->jatuh_tempo ? \Carbon\Carbon::parse($penerimaan->jatuh_tempo)->format('d/m/Y') : 'Tanpa jatuh tempo' }})
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 detail-penerimaan-card">
        <div class="card-header detail-card-header-soft fw-bold">
            Rincian Barang Diterima
        </div>
        <div class="card-body p-4">
            <div class="rincian-table-shell">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="small">
                            <tr>
                                <th style="width: 54px;">No</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Satuan</th>
                                <th class="text-end">Qty Faktur</th>
                                <th class="text-end">Qty Baik</th>
                                <th class="text-end">Qty Rusak</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @forelse ($details as $index => $detail)
                                @php
                                    $qtyFaktur = $detail->qty_faktur ?? $detail->jumlah_faktur ?? $detail->qty ?? 0;
                                    $qtyBaik = $detail->qty_baik ?? $detail->jumlah_baik ?? $qtyFaktur;
                                    $qtyRusak = $detail->qty_rusak ?? $detail->jumlah_rusak ?? 0;
                                    $hargaSatuan = $detail->harga_satuan ?? $detail->harga ?? 0;
                                    $subtotal = $detail->subtotal ?? ($qtyBaik * $hargaSatuan);
                                @endphp
                                <tr>
                                    <td class="text-muted fw-semibold">{{ $index + 1 }}</td>
                                    <td class="fw-semibold">{{ $detail->kode_barang ?? '-' }}</td>
                                    <td class="fw-bold text-dark">{{ $detail->nama_barang ?? '-' }}</td>
                                    <td>{{ $detail->satuan ?? '-' }}</td>
                                    <td class="text-end fw-medium">{{ number_format($qtyFaktur, 0, ',', '.') }}</td>
                                    <td class="text-end qty-baik-emerald">{{ number_format($qtyBaik, 0, ',', '.') }}</td>
                                    <td class="text-end text-danger fw-semibold">{{ number_format($qtyRusak, 0, ',', '.') }}</td>
                                    <td class="text-end">Rp {{ number_format($hargaSatuan, 0, ',', '.') }}</td>
                                    <td class="text-end fw-bold text-dark">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        Tidak ada rincian barang pada penerimaan ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection