@extends('layouts.app')

@section('title', 'Pengajuan Retur Barang — Toko Sinar Mart')
@section('page_title', 'Pengajuan Retur Barang dari Struk')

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

    .retur-surface-card {
        background-color: #ffffff;
        border: 1px solid #E2ECEA !important;
        border-radius: 18px !important;
        box-shadow: 0 8px 24px rgba(15, 118, 110, 0.05) !important;
    }

    .retur-teal-text {
        color: var(--brand-teal) !important;
    }

    .retur-form-control,
    .retur-form-select {
        border-radius: 11px !important;
        border-color: #D8E6E3 !important;
        background-color: #F9FCFB !important;
        transition: all 0.15s ease;
    }

    .retur-form-control:focus,
    .retur-form-select:focus {
        background-color: #ffffff !important;
        border-color: var(--brand-emerald) !important;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.14) !important;
    }

    .btn-kirim-retur {
        background: linear-gradient(135deg, var(--brand-teal), var(--brand-emerald));
        color: #ffffff;
        border: none;
        border-radius: 11px !important;
        font-weight: 600;
        padding: 0.5rem 1.2rem;
        box-shadow: 0 6px 14px rgba(15, 118, 110, 0.22);
        transition: all 0.15s ease;
    }

    .btn-kirim-retur:hover,
    .btn-kirim-retur:focus {
        color: #ffffff;
        filter: brightness(1.05);
        transform: translateY(-1px);
    }

    .retur-table-shell {
        border: 1px solid #E2ECEA;
        border-radius: 15px;
        overflow: hidden;
    }

    .retur-table-shell .table thead th {
        background-color: var(--brand-teal-soft) !important;
        color: var(--brand-teal-deep) !important;
        border-bottom: 1px solid var(--brand-teal-border) !important;
        font-weight: 700;
        padding: 0.78rem 0.9rem;
        white-space: nowrap;
    }

    .retur-table-shell .table tbody td {
        padding: 0.78rem 0.9rem;
        border-color: #EEF4F3 !important;
    }

    .badge-kondisi-soft {
        background-color: var(--brand-teal-soft) !important;
        color: var(--brand-teal-deep) !important;
        border: 1px solid var(--brand-teal-border) !important;
        border-radius: 999px;
        padding: 0.3em 0.62em;
        font-weight: 700;
        font-size: 0.7rem;
    }

    .badge-retur-disetujui {
        background-color: #D1FAE5 !important;
        color: #065F46 !important;
        border-radius: 999px;
        padding: 0.35em 0.68em;
        font-weight: 700;
    }

    .badge-retur-ditolak {
        background-color: #FEE2E2 !important;
        color: #B91C1C !important;
        border-radius: 999px;
        padding: 0.35em 0.68em;
        font-weight: 700;
    }

    .badge-retur-menunggu {
        background-color: #FEF3C7 !important;
        color: #92400E !important;
        border-radius: 999px;
        padding: 0.35em 0.68em;
        font-weight: 700;
    }

    .btn-setujui-retur {
        background: linear-gradient(135deg, var(--brand-teal), var(--brand-emerald));
        color: #ffffff;
        border: none;
        border-radius: 10px !important;
        font-weight: 600;
        padding: 0.3rem 0.7rem;
        transition: all 0.15s ease;
    }

    .btn-setujui-retur:hover,
    .btn-setujui-retur:focus {
        color: #ffffff;
        filter: brightness(1.05);
    }

    .btn-tolak-retur {
        background-color: #FFF5F5;
        color: #B91C1C;
        border: 1px solid #FECACA;
        border-radius: 10px !important;
        font-weight: 600;
        padding: 0.3rem 0.7rem;
        transition: all 0.15s ease;
    }

    .btn-tolak-retur:hover,
    .btn-tolak-retur:focus {
        background-color: #FEE2E2;
        color: #991B1B;
        border-color: #FCA5A5;
    }
</style>

@if (auth()->user()?->peran === 'kasir')
<div class="card card-clean retur-surface-card mb-4">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-arrow-return-left me-1 retur-teal-text"></i> Form Ajukan Retur Baru</h6>

        <form action="{{ route('retur.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">No. Retur</label>
                    <input type="text" name="no_retur" value="{{ old('no_retur') }}" class="form-control retur-form-control" placeholder="RTR-20261205-002" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Struk Transaksi</label>
                    <select name="transaksi_id" class="form-select retur-form-select" required>
                        <option value="">-- Pilih Struk --</option>
                        @foreach ($transaksis as $trx)
                            <option value="{{ $trx->id }}" {{ old('transaksi_id') == $trx->id ? 'selected' : '' }}>
                                {{ $trx->no_transaksi }} (Total: Rp{{ number_format($trx->total, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Kode Barang</label>
                    <input type="text" name="kode_barang" value="{{ old('kode_barang', 'B003') }}" class="form-control retur-form-control" placeholder="Contoh: B003" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Jumlah</label>
                    <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" class="form-control retur-form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Kondisi Barang</label>
                    <select name="kondisi" class="form-select retur-form-select" required>
                        <option value="baik" {{ old('kondisi') === 'baik' ? 'selected' : '' }}>Baik (Bisa dijual kembali)</option>
                        <option value="rusak" {{ old('kondisi') === 'rusak' ? 'selected' : '' }}>Rusak</option>
                    </select>
                </div>
                <div class="col-md-9">
                    <label class="form-label small fw-semibold">Alasan Retur</label>
                    <input type="text" name="alasan" value="{{ old('alasan') }}" class="form-control retur-form-control" placeholder="Contoh: Kemasan penyok / salah beli" required>
                </div>
            </div>

            <div class="mt-3 d-flex justify-content-end">
                <button type="submit" class="btn btn-kirim-retur">Kirim Pengajuan Retur</button>
            </div>
        </form>
    </div>
</div>
@endif

<div class="card card-clean retur-surface-card">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3">Daftar Pengajuan Retur</h6>
        <div class="retur-table-shell">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead>
                        <tr>
                            <th>No. Retur</th>
                            <th>No. Struk</th>
                            <th>Tanggal</th>
                            <th>Barang &amp; Kondisi</th>
                            <th>Alasan</th>
                            <th class="text-end">Nilai Retur</th>
                            <th class="text-center">Status</th>
                            @if ($isPemilik)
                                <th class="text-end">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($returs as $r)
                            @php
                                $tanggalRetur = $r->created_at;
                                $nilaiRetur = (int) ($r->jumlah ?? 0) * (int) ($r->barang?->harga_jual ?? 0);
                            @endphp
                            <tr>
                                <td class="fw-bold text-dark">{{ $r->no_retur }}</td>
                                <td>{{ $r->transaksi?->no_transaksi ?? '-' }}</td>
                                <td>{{ $tanggalRetur ? \Carbon\Carbon::parse($tanggalRetur)->format('d/m/Y') : '-' }}</td>
                                <td>
                                    <div>
                                        <strong class="text-dark">{{ $r->kode_barang }}</strong> ({{ $r->barang?->nama ?? '-' }}) x{{ $r->jumlah ?? 0 }}
                                        @if (!is_null($r->layak_jual))
                                            — <span class="badge badge-kondisi-soft">{{ (int) $r->layak_jual === 1 ? 'LAYAK JUAL' : 'TIDAK LAYAK JUAL' }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td>{{ $r->alasan }}</td>
                                <td class="text-end fw-bold text-dark">Rp{{ number_format($nilaiRetur, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    @if ($r->status === 'disetujui')
                                        <span class="badge badge-retur-disetujui">Disetujui</span>
                                    @elseif ($r->status === 'ditolak')
                                        <span class="badge badge-retur-ditolak">Ditolak</span>
                                    @else
                                        <span class="badge badge-retur-menunggu">Menunggu</span>
                                    @endif
                                </td>
                                @if ($isPemilik)
                                    <td class="text-end text-nowrap">
                                        @if ($r->status === 'menunggu')
                                            <form action="{{ route('retur.proses', $r->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="disetujui">
                                                <button type="submit" class="btn btn-sm btn-setujui-retur">Setujui</button>
                                            </form>
                                            <form action="{{ route('retur.proses', $r->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="ditolak">
                                                <button type="submit" class="btn btn-sm btn-tolak-retur">Tolak</button>
                                            </form>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isPemilik ? 8 : 7 }}" class="text-center text-muted py-3">
                                    Belum ada pengajuan retur.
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