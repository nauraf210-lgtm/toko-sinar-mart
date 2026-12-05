@extends('layouts.app')

@section('title', 'Status Pembayaran Pemasok')

@section('content')
<style>
    :root {
        --brand-teal: #0F766E;
        --brand-emerald: #059669;
        --brand-teal-deep: #115E59;
        --brand-teal-soft: #F0FDFA;
        --brand-teal-border: #CCFBF1;
    }

    .pembayaran-card {
        background-color: #ffffff;
        border: 1px solid #E2ECEA !important;
        border-radius: 18px !important;
        box-shadow: 0 8px 24px rgba(15, 118, 110, 0.05) !important;
    }

    .btn-kembali-teal-soft {
        background-color: #ffffff;
        color: #334155;
        border: 1px solid #CBD5E1;
        border-radius: 11px !important;
        font-weight: 600;
        padding: 0.42rem 0.9rem;
        transition: all 0.15s ease;
    }

    .btn-kembali-teal-soft:hover,
    .btn-kembali-teal-soft:focus {
        background-color: var(--brand-teal-soft);
        color: var(--brand-teal-deep);
        border-color: #99F6E4;
    }

    .pembayaran-table-shell {
        border: 1px solid #E2ECEA;
        border-radius: 15px;
        overflow: hidden;
    }

    .pembayaran-table-shell .table thead th {
        background-color: var(--brand-teal-soft) !important;
        color: var(--brand-teal-deep) !important;
        border-bottom: 1px solid var(--brand-teal-border) !important;
        font-weight: 700;
        padding: 0.8rem 0.95rem;
        white-space: nowrap;
    }

    .pembayaran-table-shell .table tbody td {
        padding: 0.8rem 0.95rem;
        border-color: #EEF4F3 !important;
    }

    .badge-verif-disetujui,
    .badge-bayar-lunas {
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

    .badge-verif-menunggu,
    .badge-bayar-utang {
        background-color: #FEF3C7 !important;
        color: #92400E !important;
        border-radius: 999px;
        padding: 0.35em 0.7em;
        font-weight: 700;
    }
</style>

<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Status Pembayaran</h4>
            <p class="text-muted mb-0">
                Pemasok: <strong>{{ $pemasok->nama ?? Auth::user()->nama }}</strong>
            </p>
        </div>
        <a href="{{ route('pemasok.dashboard') }}" class="btn btn-kembali-teal-soft btn-sm">
            Kembali ke Dashboard
        </a>
    </div>

    @if (session('error'))
        <div class="alert alert-danger border-0 rounded-4 shadow-sm" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="card border-0 pembayaran-card">
        <div class="card-body p-4">
            <div class="pembayaran-table-shell">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="small">
                            <tr>
                                <th style="width: 56px;">No</th>
                                <th>No. Faktur</th>
                                <th>Tanggal Faktur</th>
                                <th>Status Verifikasi</th>
                                <th>Status Pembayaran</th>
                                <th>Jatuh Tempo</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @forelse ($pembayarans as $index => $bayar)
                                @php
                                    $bayarLower = strtolower(trim((string) ($bayar->status_bayar ?? '')));
                                    $labelUtangLunas = $bayarLower === 'utang' ? 'Utang' : 'Lunas';
                                    $badgeClass = $bayarLower === 'utang' ? 'badge-bayar-utang' : 'badge-bayar-lunas';
                                @endphp
                                <tr>
                                    <td class="text-muted fw-semibold">{{ $index + 1 }}</td>
                                    <td class="fw-bold text-dark">{{ $bayar->no_faktur }}</td>
                                    <td>{{ \Carbon\Carbon::parse($bayar->tanggal)->format('d/m/Y') }}</td>
                                    <td>
                                        @if ($bayar->status_verifikasi === 'disetujui')
                                            <span class="badge badge-verif-disetujui">Disetujui</span>
                                        @elseif ($bayar->status_verifikasi === 'ditolak')
                                            <span class="badge badge-verif-ditolak">Ditolak</span>
                                        @else
                                            <span class="badge badge-verif-menunggu">Menunggu</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $badgeClass }}">{{ $labelUtangLunas }}</span>
                                        @if (!empty($bayar->status_bayar))
                                            <small class="text-muted ms-1">({{ strtoupper($bayar->status_bayar) }})</small>
                                        @endif
                                    </td>
                                    <td class="text-muted fw-medium">
                                        {{ $bayar->jatuh_tempo ? \Carbon\Carbon::parse($bayar->jatuh_tempo)->format('d/m/Y') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Belum ada data pembayaran untuk pemasok ini.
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