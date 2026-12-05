@extends('layouts.app')

@section('title', 'Daftar Pesanan Restok & Riwayat Penerimaan')

@section('content')
<style>
    :root {
        --brand-teal: #0F766E;
        --brand-emerald: #059669;
        --brand-teal-deep: #115E59;
        --brand-teal-soft: #F0FDFA;
        --brand-teal-border: #CCFBF1;
    }

    .penerimaan-card {
        background-color: #ffffff;
        border: 1px solid #E2ECEA !important;
        border-radius: 18px !important;
        box-shadow: 0 8px 24px rgba(15, 118, 110, 0.05) !important;
    }

    .btn-kembali-soft {
        background-color: #ffffff;
        color: #334155;
        border: 1px solid #CBD5E1;
        border-radius: 11px !important;
        font-weight: 600;
        padding: 0.42rem 0.9rem;
        transition: all 0.15s ease;
    }

    .btn-kembali-soft:hover,
    .btn-kembali-soft:focus {
        background-color: var(--brand-teal-soft);
        color: var(--brand-teal-deep);
        border-color: #99F6E4;
    }

    .penerimaan-table-shell {
        border: 1px solid #E2ECEA;
        border-radius: 15px;
        overflow: hidden;
    }

    .penerimaan-table-shell .table thead th {
        background-color: var(--brand-teal-soft) !important;
        color: var(--brand-teal-deep) !important;
        border-bottom: 1px solid var(--brand-teal-border) !important;
        font-weight: 700;
        padding: 0.8rem 0.95rem;
        white-space: nowrap;
    }

    .penerimaan-table-shell .table tbody td {
        padding: 0.8rem 0.95rem;
        border-color: #EEF4F3 !important;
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

    .badge-bayar-tunai,
    .badge-bayar-lunas {
        background-color: #CCFBF1 !important;
        color: #115E59 !important;
        border-radius: 999px;
        padding: 0.35em 0.7em;
        font-weight: 700;
    }

    .badge-bayar-utang {
        background-color: #FEF3C7 !important;
        color: #92400E !important;
        border-radius: 999px;
        padding: 0.35em 0.7em;
        font-weight: 700;
    }

    .btn-detail-teal {
        background-color: var(--brand-teal-soft);
        color: var(--brand-teal);
        border: 1px solid #99F6E4;
        border-radius: 10px !important;
        font-weight: 600;
        padding: 0.34rem 0.8rem;
        transition: all 0.15s ease;
    }

    .btn-detail-teal:hover,
    .btn-detail-teal:focus {
        background: linear-gradient(135deg, var(--brand-teal), var(--brand-emerald));
        color: #ffffff;
        border-color: transparent;
    }
</style>

<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Daftar Pesanan Restok &amp; Penerimaan Barang</h4>
            <p class="text-muted mb-0">
                Pemasok: <strong>{{ $pemasok->nama ?? Auth::user()->nama }}</strong> — Daftar pesanan restok / faktur penerimaan yang ditujukan kepada pemasok.
            </p>
        </div>
        <a href="{{ route('pemasok.dashboard') }}" class="btn btn-kembali-soft btn-sm">
            Kembali ke Dashboard
        </a>
    </div>

    @if (session('error'))
        <div class="alert alert-danger border-0 rounded-4 shadow-sm" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="card border-0 penerimaan-card">
        <div class="card-body p-4">
            <div class="penerimaan-table-shell">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="small">
                            <tr>
                                <th style="width: 56px;">No</th>
                                <th>No. Faktur</th>
                                <th>Tanggal</th>
                                <th>Qty Restok</th>
                                <th>Status Verifikasi</th>
                                <th>Status Bayar</th>
                                <th>Jatuh Tempo</th>
                                <th style="width: 120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @forelse ($penerimaans as $index => $item)
                                @php
                                    $statusBayar = strtolower((string) $item->status_bayar);
                                @endphp
                                <tr>
                                    <td class="text-muted fw-semibold">{{ $index + 1 }}</td>
                                    <td class="fw-bold text-dark">{{ $item->no_faktur }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="fw-bold text-dark">{{ $item->total_faktur_qty ?? 0 }}</span>
                                        <span class="text-muted">
                                            (Baik: {{ $item->total_baik ?? 0 }}, Rusak: {{ $item->total_rusak ?? 0 }})
                                        </span>
                                    </td>
                                    <td>
                                        @if ($item->status_verifikasi === 'disetujui')
                                            <span class="badge badge-verif-disetujui">Disetujui</span>
                                        @elseif ($item->status_verifikasi === 'ditolak')
                                            <span class="badge badge-verif-ditolak">Ditolak</span>
                                        @else
                                            <span class="badge badge-verif-menunggu">Menunggu</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($statusBayar === 'lunas')
                                            <span class="badge badge-bayar-lunas">Lunas</span>
                                        @elseif ($statusBayar === 'tunai')
                                            <span class="badge badge-bayar-tunai">Tunai</span>
                                        @else
                                            <span class="badge badge-bayar-utang">Utang</span>
                                        @endif
                                    </td>
                                    <td class="text-muted fw-medium">
                                        {{ $item->jatuh_tempo ? \Carbon\Carbon::parse($item->jatuh_tempo)->format('d/m/Y') : '-' }}
                                    </td>
                                    <td>
                                        <a href="{{ route('pemasok.penerimaan.show', $item->id) }}" class="btn btn-sm btn-detail-teal">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        Belum ada data pesanan restok / penerimaan barang untuk pemasok ini.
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