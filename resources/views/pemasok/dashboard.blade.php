@extends('layouts.app')

@section('title', 'Dashboard Pemasok')

@section('content')
<style>
    :root {
        --brand-teal: #0F766E;
        --brand-emerald: #059669;
        --brand-teal-deep: #115E59;
        --brand-teal-soft: #F0FDFA;
        --brand-teal-border: #CCFBF1;
    }

    .pemasok-card {
        background-color: #ffffff;
        border: 1px solid #E2ECEA !important;
        border-radius: 18px !important;
        box-shadow: 0 8px 24px rgba(15, 118, 110, 0.05) !important;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .pemasok-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(15, 118, 110, 0.08) !important;
    }

    .btn-daftar-teal {
        background: linear-gradient(135deg, var(--brand-teal), var(--brand-emerald));
        color: #ffffff;
        border: none;
        border-radius: 11px !important;
        font-weight: 600;
        padding: 0.44rem 0.95rem;
        box-shadow: 0 6px 14px rgba(15, 118, 110, 0.22);
        transition: all 0.15s ease;
    }

    .btn-daftar-teal:hover,
    .btn-daftar-teal:focus {
        color: #ffffff;
        filter: brightness(1.05);
        transform: translateY(-1px);
    }

    .btn-bayar-soft {
        background-color: #ffffff;
        color: #334155;
        border: 1px solid #CBD5E1;
        border-radius: 11px !important;
        font-weight: 600;
        padding: 0.44rem 0.95rem;
        transition: all 0.15s ease;
    }

    .btn-bayar-soft:hover,
    .btn-bayar-soft:focus {
        background-color: var(--brand-teal-soft);
        color: var(--brand-teal-deep);
        border-color: #99F6E4;
    }

    .stat-total-teal {
        color: var(--brand-teal) !important;
    }

    .stat-utang-emerald {
        color: var(--brand-emerald) !important;
    }

    .info-box-soft {
        background-color: var(--brand-teal-soft);
        border: 1px solid var(--brand-teal-border);
        border-radius: 14px;
        padding: 0.95rem 1.1rem;
    }
</style>

<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Dashboard Pemasok</h4>
            <p class="text-muted mb-0">
                Selamat datang, <strong>{{ $pemasok->nama ?? Auth::user()->nama }}</strong>
                @if(!empty($pemasok->kontak))
                    <span class="ms-2">• Kontak: {{ $pemasok->kontak }}</span>
                @endif
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('pemasok.penerimaan.index') }}" class="btn btn-daftar-teal btn-sm">
                Daftar Penerimaan
            </a>
            <a href="{{ route('pemasok.pembayaran.index') }}" class="btn btn-bayar-soft btn-sm">
                Status Pembayaran
            </a>
        </div>
    </div>

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-4 shadow-sm" role="alert">
            {{ session('error') }}
        </div>
    @endif

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-4 shadow-sm" role="alert">
            {{ session('status') }}
        </div>
    @endif

    <div class="row g-3 g-md-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 pemasok-card h-100">
                <div class="card-body p-4">
                    <div class="text-muted small fw-medium mb-1">Total Faktur Penerimaan</div>
                    <h3 class="mb-0 fw-bold stat-total-teal">{{ $totalFaktur ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 pemasok-card h-100">
                <div class="card-body p-4">
                    <div class="text-muted small fw-medium mb-1">Menunggu Verifikasi</div>
                    <h3 class="mb-0 fw-bold text-warning">{{ $menungguVerifikasi ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 pemasok-card h-100">
                <div class="card-body p-4">
                    <div class="text-muted small fw-medium mb-1">Faktur Status Utang</div>
                    <h3 class="mb-0 fw-bold stat-utang-emerald">{{ $statusUtang ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 pemasok-card">
        <div class="card-body p-4">
            <h6 class="card-title fw-bold mb-2">Informasi Akun &amp; Akses</h6>
            <div class="info-box-soft">
                <p class="text-muted small mb-0">
                    Anda masuk sebagai peran <strong>Pemasok</strong> (Read-Only). Anda dapat memantau riwayat penerimaan barang, rincian item per faktur, serta status pembayaran untuk pemasok Anda.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection