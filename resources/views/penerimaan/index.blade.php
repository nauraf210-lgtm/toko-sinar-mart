@extends('layouts.app')

@section('title', 'Penerimaan Barang — Toko Sinar Mart')
@section('page_title', 'Daftar Penerimaan Barang dari Pemasok')

@section('content')
@php $isPemilik = auth()->user()?->peran === 'pemilik'; @endphp

<style>
    :root {
        --brand-teal: #0F766E;
        --brand-emerald: #059669;
        --brand-teal-deep: #115E59;
        --brand-teal-soft: #F0FDFA;
        --brand-teal-border: #CCFBF1;
    }

    .penerimaan-index-card {
        background-color: #ffffff;
        border: 1px solid #E2ECEA !important;
        border-radius: 18px !important;
        box-shadow: 0 8px 24px rgba(15, 118, 110, 0.05) !important;
    }

    .btn-catat-penerimaan {
        background: linear-gradient(135deg, var(--brand-teal), var(--brand-emerald));
        color: #ffffff;
        border: none;
        border-radius: 11px !important;
        font-weight: 600;
        padding: 0.42rem 0.92rem;
        box-shadow: 0 6px 14px rgba(15, 118, 110, 0.22);
        transition: all 0.15s ease;
    }

    .btn-catat-penerimaan:hover,
    .btn-catat-penerimaan:focus {
        color: #ffffff;
        filter: brightness(1.05);
        transform: translateY(-1px);
    }

    .penerimaan-index-table-shell {
        border: 1px solid #E2ECEA;
        border-radius: 15px;
        overflow: hidden;
    }

    .penerimaan-index-table-shell .table thead th {
        background-color: var(--brand-teal-soft) !important;
        color: var(--brand-teal-deep) !important;
        border-bottom: 1px solid var(--brand-teal-border) !important;
        font-weight: 700;
        padding: 0.8rem 0.9rem;
        white-space: nowrap;
    }

    .penerimaan-index-table-shell .table tbody td {
        padding: 0.8rem 0.9rem;
        border-color: #EEF4F3 !important;
    }

    .qty-baik-text {
        color: var(--brand-emerald) !important;
        font-weight: 700;
    }

    .badge-bayar-metode {
        background-color: var(--brand-teal-soft) !important;
        color: var(--brand-teal-deep) !important;
        border: 1px solid var(--brand-teal-border) !important;
        border-radius: 999px;
        padding: 0.34em 0.65em;
        font-weight: 700;
    }

    .badge-bayar-lunas {
        background-color: #D1FAE5 !important;
        color: #065F46 !important;
        border-radius: 999px;
        padding: 0.34em 0.65em;
        font-weight: 700;
    }

    .badge-bayar-utang {
        background-color: #FEF3C7 !important;
        color: #92400E !important;
        border-radius: 999px;
        padding: 0.34em 0.65em;
        font-weight: 700;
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

    .btn-setujui-teal {
        background: linear-gradient(135deg, var(--brand-teal), var(--brand-emerald));
        color: #ffffff;
        border: none;
        border-radius: 10px !important;
        font-weight: 600;
        padding: 0.32rem 0.72rem;
        transition: all 0.15s ease;
    }

    .btn-setujui-teal:hover,
    .btn-setujui-teal:focus {
        color: #ffffff;
        filter: brightness(1.05);
    }

    .btn-tolak-soft {
        background-color: #FFF5F5;
        color: #B91C1C;
        border: 1px solid #FECACA;
        border-radius: 10px !important;
        font-weight: 600;
        padding: 0.32rem 0.72rem;
        transition: all 0.15s ease;
    }

    .btn-tolak-soft:hover,
    .btn-tolak-soft:focus {
        background-color: #FEE2E2;
        color: #991B1B;
        border-color: #FCA5A5;
    }

    .btn-lunasi-teal {
        background-color: var(--brand-teal-soft);
        color: var(--brand-teal-deep);
        border: 1px solid #99F6E4;
        border-radius: 10px !important;
        font-weight: 600;
        padding: 0.3rem 0.68rem;
        transition: all 0.15s ease;
    }

    .btn-lunasi-teal:hover,
    .btn-lunasi-teal:focus {
        background: linear-gradient(135deg, var(--brand-teal), var(--brand-emerald));
        color: #ffffff;
        border-color: transparent;
    }
</style>

<div class="card card-clean penerimaan-index-card">
    <div class="card-body p-4">
        @if (session('success'))
            <div class="alert alert-success border-0 rounded-4 shadow-sm mb-3" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-3" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-3" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h6 class="fw-bold mb-0">Riwayat Faktur Penerimaan</h6>
                <small class="text-muted">Stok diperbarui setelah Pemilik memverifikasi faktur berstatus menunggu.</small>
            </div>
            @if (auth()->user()?->peran === 'admin_gudang')
                <a href="{{ route('penerimaan.create') }}" class="btn btn-sm btn-catat-penerimaan">
                    <i class="bi bi-plus-lg me-1"></i> Catat Penerimaan
                </a>
            @endif
        </div>

        <div class="penerimaan-index-table-shell">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="small">
                        <tr>
                            <th>No. Faktur</th>
                            <th>Tanggal</th>
                            <th>Pemasok</th>
                            <th>Rincian Barang</th>
                            <th>Pembayaran & Jatuh Tempo</th>
                            <th class="text-center">Status Verifikasi</th>
                            <th>Dicatat Oleh</th>
                            @if ($isPemilik)
                                <th class="text-end">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse ($penerimaans as $p)
                            @php
                                $statusBayar = strtolower((string) $p->status_bayar);
                            @endphp
                            <tr>
                                <td class="fw-bold text-dark">{{ $p->no_faktur }}</td>
                                <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y') }}</td>
                                <td>{{ $p->pemasok?->nama ?? '-' }}</td>
                                <td>
                                    @foreach ($p->details as $d)
                                        <div class="mb-1">
                                            <span class="fw-bold text-dark">{{ $d->kode_barang }}</span>
                                            ({{ $d->barang?->nama ?? 'Barang' }}) —
                                            Faktur: <strong>{{ $d->jumlah_faktur }}</strong>,
                                            Baik: <span class="qty-baik-text">{{ $d->jumlah_baik }}</span>,
                                            Rusak: <span class="text-danger fw-bold">{{ $d->jumlah_rusak }}</span>
                                            @if ($d->catatan)
                                                <div class="text-muted fst-italic">{{ $d->catatan }}</div>
                                            @endif
                                        </div>
                                    @endforeach
                                </td>
                                <td>
                                    @if ($statusBayar === 'lunas')
                                        <span class="badge badge-bayar-lunas text-uppercase">LUNAS</span>
                                    @elseif ($statusBayar === 'utang')
                                        <span class="badge badge-bayar-utang text-uppercase">UTANG</span>
                                    @else
                                        <span class="badge badge-bayar-metode text-uppercase">{{ $p->status_bayar ?: '-' }}</span>
                                    @endif

                                    @if ($p->jatuh_tempo)
                                        <div class="text-muted mt-1" style="font-size: 0.75rem;">
                                            Jatuh Tempo: <strong>{{ \Carbon\Carbon::parse($p->jatuh_tempo)->format('d/m/Y') }}</strong>
                                        </div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($p->status_verifikasi === 'disetujui')
                                        <span class="badge badge-verif-disetujui">Disetujui</span>
                                    @elseif ($p->status_verifikasi === 'ditolak')
                                        <span class="badge badge-verif-ditolak">Ditolak</span>
                                    @else
                                        <span class="badge badge-verif-menunggu">Menunggu</span>
                                    @endif
                                </td>
                                <td>{{ $p->pembuat?->nama ?? '-' }}</td>
                                @if ($isPemilik)
                                    <td class="text-end">
                                        <div class="d-flex flex-column align-items-end gap-1">
                                            @if ($p->status_verifikasi === 'menunggu')
                                                <div class="d-flex gap-1">
                                                    <form action="{{ route('penerimaan.verifikasi', $p->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status_verifikasi" value="disetujui">
                                                        <button type="submit" class="btn btn-sm btn-setujui-teal">Setujui</button>
                                                    </form>
                                                    <form action="{{ route('penerimaan.verifikasi', $p->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status_verifikasi" value="ditolak">
                                                        <button type="submit" class="btn btn-sm btn-tolak-soft">Tolak</button>
                                                    </form>
                                                </div>
                                            @endif

                                            @if ($statusBayar === 'utang')
                                                <form action="{{ route('penerimaan.lunasi', $p->id) }}" method="POST" class="d-flex flex-wrap justify-content-end gap-1 mt-1">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="text"
                                                           name="catatan_pelunasan"
                                                           class="form-control form-control-sm"
                                                           style="width: 155px; border-radius: 9px;"
                                                           placeholder="Catatan pelunasan..."
                                                           required>
                                                    <button type="submit" class="btn btn-sm btn-lunasi-teal text-nowrap">
                                                        Tandai Lunas
                                                    </button>
                                                </form>
                                            @elseif ($p->status_verifikasi !== 'menunggu')
                                                <span class="text-muted">-</span>
                                            @endif
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isPemilik ? 8 : 7 }}" class="text-center text-muted py-4">
                                    Belum ada data penerimaan barang.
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