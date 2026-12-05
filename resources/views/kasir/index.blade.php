@extends('layouts.app')

@section('title', 'Shift & Transaksi Kasir — Toko Sinar Mart')
@section('page_title', 'Operasional Shift & Transaksi Kasir')

@section('content')
<style>
    :root {
        --brand-teal: #0F766E;
        --brand-emerald: #059669;
        --brand-teal-deep: #115E59;
        --brand-teal-soft: #F0FDFA;
        --brand-teal-border: #CCFBF1;
    }

    .kasir-surface-card {
        background-color: #ffffff;
        border: 1px solid #E2ECEA !important;
        border-radius: 18px !important;
        box-shadow: 0 8px 24px rgba(15, 118, 110, 0.05) !important;
    }

    .kasir-teal-text {
        color: var(--brand-teal) !important;
    }

    .kasir-emerald-text {
        color: var(--brand-emerald) !important;
    }

    .btn-kasir-primary {
        background: linear-gradient(135deg, var(--brand-teal), var(--brand-emerald));
        color: #ffffff;
        border: none;
        border-radius: 11px !important;
        font-weight: 600;
        box-shadow: 0 6px 14px rgba(15, 118, 110, 0.22);
        transition: all 0.15s ease;
    }

    .btn-kasir-primary:hover,
    .btn-kasir-primary:focus {
        color: #ffffff;
        filter: brightness(1.05);
        transform: translateY(-1px);
    }

    .btn-kasir-primary:disabled {
        opacity: 0.55;
        transform: none;
        box-shadow: none;
    }

    .btn-kasir-outline {
        background-color: #ffffff;
        color: var(--brand-teal);
        border: 1px solid #99F6E4;
        border-radius: 10px !important;
        font-weight: 600;
        transition: all 0.15s ease;
    }

    .btn-kasir-outline:hover,
    .btn-kasir-outline:focus,
    .category-filter-btn.active {
        background: linear-gradient(135deg, var(--brand-teal), var(--brand-emerald)) !important;
        color: #ffffff !important;
        border-color: transparent !important;
        font-weight: 600;
    }

    .kasir-input-soft {
        border-radius: 11px !important;
        border-color: #D8E6E3 !important;
        background-color: #F9FCFB !important;
        transition: all 0.15s ease;
    }

    .kasir-input-soft:focus {
        background-color: #ffffff !important;
        border-color: var(--brand-emerald) !important;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.14) !important;
    }

    .shift-box-soft {
        background-color: #F9FCFB;
        border: 1px solid #E2ECEA;
        border-radius: 14px;
    }

    .kasir-product-card {
        cursor: pointer;
        border: 1px solid #E2ECEA !important;
        border-radius: 14px !important;
        background-color: #ffffff;
        transition: transform 0.14s ease, box-shadow 0.14s ease, border-color 0.14s ease;
    }

    .kasir-product-card:hover {
        transform: translateY(-2px);
        border-color: #99F6E4 !important;
        box-shadow: 0 8px 20px rgba(15, 118, 110, 0.08) !important;
    }

    .kasir-table-shell {
        border: 1px solid #E2ECEA;
        border-radius: 14px;
        overflow: hidden;
    }

    .kasir-table-shell .table thead th {
        background-color: var(--brand-teal-soft) !important;
        color: var(--brand-teal-deep) !important;
        border-bottom: 1px solid var(--brand-teal-border) !important;
        font-weight: 700;
        padding: 0.72rem 0.85rem;
    }

    .kasir-table-shell .table tbody td {
        padding: 0.72rem 0.85rem;
        border-color: #EEF4F3 !important;
    }

    .badge-soft-success {
        background-color: #D1FAE5 !important;
        color: #065F46 !important;
        border-radius: 999px;
        padding: 0.35em 0.65em;
        font-weight: 700;
    }

    .badge-soft-secondary {
        background-color: #F1F5F9 !important;
        color: #475569 !important;
        border-radius: 999px;
        padding: 0.35em 0.65em;
        font-weight: 700;
    }

    .badge-soft-danger {
        background-color: #FEE2E2 !important;
        color: #B91C1C !important;
        border-radius: 999px;
        padding: 0.35em 0.65em;
        font-weight: 700;
    }

    .struk-kertas {
        font-family: 'Courier New', Courier, monospace;
        background: #ffffff;
        color: #111111;
        width: 340px;
        max-width: 100%;
        margin: 0 auto;
        padding: 16px;
        border: 1px dashed #888888;
        border-radius: 10px;
        font-size: 13px;
        line-height: 1.45;
    }

    .struk-garis {
        border-top: 1px dashed #555555;
        margin: 8px 0;
    }

    @media print {
        body * {
            visibility: hidden !important;
        }
        #areaCetakStruk, #areaCetakStruk * {
            visibility: visible !important;
        }
        #areaCetakStruk {
            position: fixed !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .struk-kertas {
            border: none !important;
            border-radius: 0 !important;
            width: 100% !important;
            max-width: 80mm !important;
        }
        .no-print {
            display: none !important;
        }
    }
</style>

<div class="row g-3 g-md-4 mb-4">
    {{-- Panel Shift --}}
    <div class="col-lg-5">
        <div class="card card-clean kasir-surface-card h-100">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-cash-stack me-1 kasir-teal-text"></i> Status Shift Kasir</h6>

                @if (!$shiftAktif)
                    <div class="alert alert-warning border-0 rounded-4 small">
                        Belum ada shift terbuka. Masukkan modal awal untuk memulai shift.
                    </div>
                    <form action="{{ route('shift.buka') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Modal Awal (Rp)</label>
                            <input type="number" name="modal_awal" value="{{ old('modal_awal', 200000) }}" min="0" class="form-control kasir-input-soft" required>
                        </div>
                        <button type="submit" class="btn btn-kasir-primary w-100 py-2">Buka Shift</button>
                    </form>
                @else
                    <div class="p-3 shift-box-soft mb-3 small">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted">Status:</span>
                            <span class="badge badge-soft-success">TERBUKA</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Waktu Buka:</span>
                            <span class="fw-medium">{{ $shiftAktif->waktu_buka }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Modal Awal:</span>
                            <span class="fw-medium">Rp{{ number_format($shiftAktif->modal_awal, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Perkiraan Kas Tunai Sistem:</span>
                            <span class="fw-bold kasir-teal-text">Rp{{ number_format($kasSistem, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <form action="{{ route('shift.tutup', $shiftAktif->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Uang Fisik Akhir di Laci (Rp)</label>
                            <input type="number" name="uang_fisik_akhir" value="{{ old('uang_fisik_akhir') }}" min="0" class="form-control kasir-input-soft" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Catatan Klarifikasi (Wajib jika ada selisih)</label>
                            <textarea name="catatan_klarifikasi" rows="2" class="form-control kasir-input-soft" placeholder="Jelaskan bila uang fisik berbeda dengan sistem...">{{ old('catatan_klarifikasi') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-danger rounded-3 w-100 py-2 fw-semibold">Tutup &amp; Kunci Shift</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- Panel Kasir Interaktif (Kategori, Keranjang +/-, Diskon 5%, Metode Bayar & Struk) --}}
    <div class="col-lg-7">
        <div class="card card-clean kasir-surface-card h-100">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-receipt me-1 kasir-teal-text"></i> Kasir &amp; Keranjang Penjualan</h6>
                    <button type="button" class="btn btn-outline-secondary rounded-3 btn-sm fw-medium" id="btnBersihkanKeranjang">
                        Reset Keranjang
                    </button>
                </div>

                @if (!$shiftAktif)
                    <div class="alert alert-light border rounded-4 small text-muted mb-3">
                        Shift belum dibuka. Kamu tetap bisa melihat katalog dan simulasi keranjang, namun transaksi baru bisa disimpan setelah shift dibuka.
                    </div>
                @endif

                {{-- Filter Kategori --}}
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="small text-muted fw-medium">Kategori:</span>
                    <button type="button" class="btn btn-sm btn-kasir-outline category-filter-btn active" data-kategori="semua">Semua</button>
                    <button type="button" class="btn btn-sm btn-kasir-outline category-filter-btn" data-kategori="snack">Snack</button>
                    <button type="button" class="btn btn-sm btn-kasir-outline category-filter-btn" data-kategori="minuman">Minuman</button>
                    <button type="button" class="btn btn-sm btn-kasir-outline category-filter-btn" data-kategori="sembako">Sembako</button>
                </div>

                {{-- Daftar Barang --}}
                <div class="row g-2 mb-3" style="max-height: 220px; overflow-y: auto;" id="daftarBarangKasir">
                    @forelse ($barangs as $b)
                        @php
                            $kat = strtolower(trim($b->kategori ?? ''));
                        @endphp
                        <div class="col-sm-6 col-md-4 item-barang-kasir" data-kategori="{{ $kat }}">
                            <div class="p-2 h-100 kasir-product-card"
                                 data-kode="{{ $b->kode }}"
                                 data-nama="{{ $b->nama }}"
                                 data-kategori="{{ $b->kategori ?? '-' }}"
                                 data-harga="{{ (int) $b->harga_jual }}"
                                 data-stok="{{ (int) $b->stok }}">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="badge rounded-pill" style="background-color: var(--brand-teal-soft); color: var(--brand-teal-deep); border: 1px solid var(--brand-teal-border); font-size: 0.7rem;">
                                        {{ $b->kategori ?? 'Umum' }}
                                    </span>
                                    <span class="text-muted" style="font-size: 0.72rem;">Stok: <strong class="label-stok-barang">{{ $b->stok }}</strong></span>
                                </div>
                                <div class="fw-semibold small text-dark text-truncate" title="{{ $b->nama }}">{{ $b->nama }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">{{ $b->kode }}</div>
                                <div class="fw-bold kasir-teal-text small mt-1">Rp{{ number_format($b->harga_jual, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="text-center text-muted small py-3">Tidak ada barang aktif dengan stok tersedia.</div>
                        </div>
                    @endforelse
                </div>

                {{-- Keranjang Belanja (+/-) --}}
                <div class="kasir-table-shell mb-3" style="max-height: 185px; overflow-y: auto;">
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0 small">
                            <thead>
                                <tr>
                                    <th>Barang</th>
                                    <th class="text-center" style="width: 115px;">Jumlah</th>
                                    <th class="text-end">Subtotal</th>
                                    <th style="width: 28px;"></th>
                                </tr>
                            </thead>
                            <tbody id="keranjangBody">
                                <tr id="barisKeranjangKosong">
                                    <td colspan="4" class="text-center text-muted py-3">Klik barang di atas untuk memasukkan ke keranjang.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Ringkasan Total Sebelum Bayar --}}
                <div class="p-3 shift-box-soft mb-3 small">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-semibold" id="tampilSubtotal">Rp0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Diskon 5% <span class="text-secondary">(belanja &gt; Rp100.000)</span></span>
                        <span class="fw-semibold kasir-emerald-text" id="tampilDiskon">-Rp0</span>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Total Sebelum Bayar</span>
                        <span class="fw-bold fs-6 kasir-teal-text" id="tampilTotal">Rp0</span>
                    </div>
                </div>

                {{-- No. Struk Opsional, Metode Pembayaran & Uang Bayar --}}
                <div class="row g-2 mb-3 small">
                    <div class="col-md-5">
                        <label class="form-label fw-semibold mb-1">No. Struk (Opsional)</label>
                        <input type="text" id="inputNoStruk" class="form-control form-control-sm kasir-input-soft" placeholder="Otomatis jika kosong">
                    </div>
                    <div class="col-md-7">
                        <label class="form-label fw-semibold mb-1">Metode Pembayaran</label>
                        <div class="btn-group w-100 btn-group-sm" role="group">
                            <input type="radio" class="btn-check" name="metode_bayar_kasir" id="metodeTunai" value="tunai" checked>
                            <label class="btn btn-outline-secondary" for="metodeTunai">Tunai</label>

                            <input type="radio" class="btn-check" name="metode_bayar_kasir" id="metodeQris" value="qris">
                            <label class="btn btn-outline-secondary" for="metodeQris">QRIS</label>

                            <input type="radio" class="btn-check" name="metode_bayar_kasir" id="metodeTransfer" value="transfer">
                            <label class="btn btn-outline-secondary" for="metodeTransfer">Transfer</label>
                        </div>
                    </div>
                </div>

                <div id="blokPembayaranTunai" class="row g-2 align-items-center mb-3 small">
                    <div class="col-sm-6">
                        <label for="inputNominalBayar" class="form-label fw-semibold mb-1">Uang Diterima (Rp)</label>
                        <input type="number" id="inputNominalBayar" class="form-control form-control-sm kasir-input-soft" min="0" step="500" placeholder="Masukkan nominal tunai">
                    </div>
                    <div class="col-sm-6">
                        <div class="p-2 shift-box-soft mt-sm-4 d-flex justify-content-between px-3">
                            <span class="text-muted">Kembalian:</span>
                            <strong class="kasir-emerald-text" id="tampilKembalian">Rp0</strong>
                        </div>
                    </div>
                </div>

                <div id="blokPembayaranNonTunai" class="alert border-0 rounded-4 py-2 small d-none mb-3" style="background-color: var(--brand-teal-soft); color: var(--brand-teal-deep);">
                    Pembayaran non-tunai diproses otomatis sebesar <strong>Total Sebelum Bayar</strong>.
                </div>

                <div id="alertKasir" class="alert alert-danger border-0 rounded-4 py-2 small d-none mb-3"></div>

                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-kasir-primary px-3 py-2" id="btnSimpanTransaksi" {{ !$shiftAktif ? 'disabled' : '' }}>
                        <i class="bi bi-check2-circle me-1"></i> Bayar &amp; Tampilkan Struk
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Riwayat Transaksi Terbaru --}}
<div class="card card-clean kasir-surface-card mb-4">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3">Riwayat Transaksi Kasir</h6>
        <div class="kasir-table-shell">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead>
                        <tr>
                            <th>No. Struk</th>
                            <th>Waktu</th>
                            <th>Item</th>
                            <th>Metode</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksis as $t)
                            <tr class="{{ $t->status === 'diduga_duplikat' ? 'table-danger bg-opacity-25' : '' }}">
                                <td class="fw-semibold">{{ $t->no_transaksi ?? $t->no_struk }}</td>
                                <td>{{ $t->waktu ?? $t->waktu_transaksi }}</td>
                                <td>
                                    @foreach ($t->details as $d)
                                        <div>{{ $d->kode_barang }} ({{ $d->barang?->nama }}) x{{ $d->jumlah ?? $d->qty }}</div>
                                    @endforeach
                                </td>
                                <td class="text-uppercase">{{ $t->metode_bayar }}</td>
                                <td class="text-end fw-bold">Rp{{ number_format($t->total, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    @if ($t->status === 'diduga_duplikat')
                                        <span class="badge badge-soft-danger">Diduga Duplikat</span>
                                        @if ($t->catatan_duplikat)
                                            <div class="text-danger mt-1" style="font-size: 0.72rem;">{{ $t->catatan_duplikat }}</div>
                                        @endif
                                    @elseif ($t->status === 'dibatalkan')
                                        <span class="badge badge-soft-secondary">Dibatalkan</span>
                                    @else
                                        <span class="badge badge-soft-success">Valid</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">Belum ada transaksi tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Riwayat Shift --}}
<div class="card card-clean kasir-surface-card">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3">Riwayat Shift</h6>
        <div class="kasir-table-shell">
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0 small">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Buka</th>
                            <th>Tutup</th>
                            <th class="text-end">Modal Awal</th>
                            <th class="text-end">Uang Fisik</th>
                            <th class="text-end">Selisih</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayatShift as $s)
                            @php
                                $uangFisikRow = $s->uang_fisik ?? $s->uang_fisik_akhir ?? null;
                                $statusShiftRow = $s->status ?? (is_null($s->waktu_tutup) ? 'terbuka' : 'ditutup');
                            @endphp
                            <tr>
                                <td>#{{ $s->id }}</td>
                                <td>{{ $s->waktu_buka }}</td>
                                <td>{{ $s->waktu_tutup ?? '-' }}</td>
                                <td class="text-end">Rp{{ number_format($s->modal_awal, 0, ',', '.') }}</td>
                                <td class="text-end">{{ $uangFisikRow !== null ? 'Rp' . number_format($uangFisikRow, 0, ',', '.') : '-' }}</td>
                                <td class="text-end {{ ($s->selisih ?? 0) !== 0 ? 'text-danger fw-semibold' : '' }}">
                                    {{ $s->selisih !== null ? 'Rp' . number_format($s->selisih, 0, ',', '.') : '-' }}
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $statusShiftRow === 'terbuka' ? 'badge-soft-success' : 'badge-soft-secondary' }}">
                                        {{ strtoupper($statusShiftRow) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">Belum ada riwayat shift.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Struk Setelah Pembayaran --}}
<div class="modal fade" id="modalStrukKasir" tabindex="-1" aria-labelledby="modalStrukKasirLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header no-print">
                <h6 class="modal-title fw-bold" id="modalStrukKasirLabel">Struk Pembayaran</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body" id="areaCetakStruk">
                <div class="struk-kertas" id="isiStrukKasir"></div>
            </div>
            <div class="modal-footer no-print">
                <button type="button" class="btn btn-outline-secondary rounded-3 btn-sm" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-kasir-primary btn-sm px-3" id="btnCetakStruk">
                    <i class="bi bi-printer me-1"></i> Cetak Struk
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const keranjang = new Map(); // kode -> { kode, nama, kategori, harga, stok, jumlah }

    const tombolKategori = document.querySelectorAll('.category-filter-btn');
    const itemBarangList = document.querySelectorAll('.item-barang-kasir');
    const kartuBarangList = document.querySelectorAll('.kasir-product-card');
    const keranjangBody = document.getElementById('keranjangBody');
    const tampilSubtotal = document.getElementById('tampilSubtotal');
    const tampilDiskon = document.getElementById('tampilDiskon');
    const tampilTotal = document.getElementById('tampilTotal');
    const tampilKembalian = document.getElementById('tampilKembalian');
    const inputNoStruk = document.getElementById('inputNoStruk');
    const inputNominalBayar = document.getElementById('inputNominalBayar');
    const blokPembayaranTunai = document.getElementById('blokPembayaranTunai');
    const blokPembayaranNonTunai = document.getElementById('blokPembayaranNonTunai');
    const alertKasir = document.getElementById('alertKasir');
    const btnSimpanTransaksi = document.getElementById('btnSimpanTransaksi');
    const btnBersihkanKeranjang = document.getElementById('btnBersihkanKeranjang');
    const isiStrukKasir = document.getElementById('isiStrukKasir');
    const btnCetakStruk = document.getElementById('btnCetakStruk');
    const modalStrukEl = document.getElementById('modalStrukKasir');
    const modalStruk = window.bootstrap ? new bootstrap.Modal(modalStrukEl) : null;
    const shiftTerbuka = {{ $shiftAktif ? 'true' : 'false' }};

    function formatRp(angka) {
        return 'Rp' + Number(angka || 0).toLocaleString('id-ID');
    }

    function formatRibuan(angka) {
        return Number(angka || 0).toLocaleString('id-ID');
    }

    function getMetodeTerpilih() {
        const dipilih = document.querySelector('input[name="metode_bayar_kasir"]:checked');
        return dipilih ? dipilih.value : 'tunai';
    }

    function tampilkanError(pesan) {
        alertKasir.textContent = pesan;
        alertKasir.classList.remove('d-none');
    }

    function sembunyikanError() {
        alertKasir.classList.add('d-none');
        alertKasir.textContent = '';
    }

    function hitungTotalDanKembalian() {
        let subtotal = 0;
        keranjang.forEach(item => {
            subtotal += item.harga * item.jumlah;
        });

        const diskon = subtotal > 100000 ? Math.round(subtotal * 0.05) : 0;
        const total = Math.max(0, subtotal - diskon);

        tampilSubtotal.textContent = formatRp(subtotal);
        tampilDiskon.textContent = '-' + formatRp(diskon);
        tampilTotal.textContent = formatRp(total);

        const metode = getMetodeTerpilih();
        const uangBayar = Number(inputNominalBayar.value || 0);
        const kembalian = metode === 'tunai' ? Math.max(0, uangBayar - total) : 0;
        tampilKembalian.textContent = formatRp(kembalian);

        const siapBayar = shiftTerbuka && keranjang.size > 0 && total > 0 && (metode !== 'tunai' || uangBayar >= total);
        btnSimpanTransaksi.disabled = !siapBayar;
    }

    function renderKeranjang() {
        sembunyikanError();

        if (keranjang.size === 0) {
            keranjangBody.innerHTML = `
                <tr id="barisKeranjangKosong">
                    <td colspan="4" class="text-center text-muted py-3">Klik barang di atas untuk memasukkan ke keranjang.</td>
                </tr>
            `;
            hitungTotalDanKembalian();
            return;
        }

        let html = '';
        keranjang.forEach(item => {
            const sub = item.harga * item.jumlah;
            html += `
                <tr>
                    <td>
                        <div class="fw-semibold">${item.nama}</div>
                        <div class="text-muted" style="font-size: 0.72rem;">${formatRp(item.harga)}</div>
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-secondary btn-kurang-qty" data-kode="${item.kode}">-</button>
                            <span class="btn btn-light px-2 disabled text-dark fw-semibold">${item.jumlah}</span>
                            <button type="button" class="btn btn-outline-secondary btn-tambah-qty" data-kode="${item.kode}">+</button>
                        </div>
                    </td>
                    <td class="text-end fw-semibold">${formatRp(sub)}</td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm text-danger p-0 btn-hapus-item" data-kode="${item.kode}" title="Hapus">&times;</button>
                    </td>
                </tr>
            `;
        });

        keranjangBody.innerHTML = html;
        hitungTotalDanKembalian();
    }

    function tambahBarangKeKeranjang(data) {
        sembunyikanError();

        if (data.stok <= 0) {
            tampilkanError(`Stok ${data.nama} habis.`);
            return;
        }

        const ada = keranjang.get(data.kode);
        if (ada) {
            if (ada.jumlah >= ada.stok) {
                tampilkanError(`Jumlah ${ada.nama} sudah mencapai stok tersedia (${ada.stok}).`);
                return;
            }
            ada.jumlah += 1;
        } else {
            keranjang.set(data.kode, {
                kode: data.kode,
                nama: data.nama,
                kategori: data.kategori,
                harga: data.harga,
                stok: data.stok,
                jumlah: 1,
            });
        }

        renderKeranjang();
    }

    // Filter kategori: Semua, Snack, Minuman, Sembako
    tombolKategori.forEach(btn => {
        btn.addEventListener('click', function () {
            tombolKategori.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const targetKat = this.dataset.kategori;
            itemBarangList.forEach(el => {
                const katEl = el.dataset.kategori;
                if (targetKat === 'semua' || katEl === targetKat) {
                    el.classList.remove('d-none');
                } else {
                    el.classList.add('d-none');
                }
            });
        });
    });

    // Klik kartu barang
    kartuBarangList.forEach(card => {
        card.addEventListener('click', function () {
            tambahBarangKeKeranjang({
                kode: this.dataset.kode,
                nama: this.dataset.nama,
                kategori: this.dataset.kategori,
                harga: Number(this.dataset.harga),
                stok: Number(this.dataset.stok),
            });
        });
    });

    // Tombol + / - / hapus di keranjang
    keranjangBody.addEventListener('click', function (e) {
        const tombol = e.target.closest('button');
        if (!tombol) return;

        const kode = tombol.dataset.kode;
        const item = keranjang.get(kode);
        if (!item) return;

        if (tombol.classList.contains('btn-tambah-qty')) {
            if (item.jumlah >= item.stok) {
                tampilkanError(`Stok ${item.nama} hanya tersedia ${item.stok}.`);
                return;
            }
            item.jumlah += 1;
        } else if (tombol.classList.contains('btn-kurang-qty')) {
            item.jumlah -= 1;
            if (item.jumlah <= 0) {
                keranjang.delete(kode);
            }
        } else if (tombol.classList.contains('btn-hapus-item')) {
            keranjang.delete(kode);
        }

        renderKeranjang();
    });

    // Ubah metode pembayaran (Tunai / QRIS / Transfer)
    document.querySelectorAll('input[name="metode_bayar_kasir"]').forEach(radio => {
        radio.addEventListener('change', function () {
            if (this.value === 'tunai') {
                blokPembayaranTunai.classList.remove('d-none');
                blokPembayaranNonTunai.classList.add('d-none');
            } else {
                blokPembayaranTunai.classList.add('d-none');
                blokPembayaranNonTunai.classList.remove('d-none');
            }
            hitungTotalDanKembalian();
        });
    });

    inputNominalBayar.addEventListener('input', hitungTotalDanKembalian);

    btnBersihkanKeranjang.addEventListener('click', function () {
        keranjang.clear();
        inputNominalBayar.value = '';
        renderKeranjang();
    });

    function tampilkanStruk(struk) {
        const barisItem = struk.items.map(it => `
            <div class="d-flex justify-content-between gap-2">
                <span class="text-truncate">${it.nama}</span>
                <span class="text-nowrap">${it.qty} x ${formatRibuan(it.harga)} &nbsp;${formatRibuan(it.subtotal)}</span>
            </div>
        `).join('');

        const barisDiskon = struk.diskon > 0
            ? `<div class="d-flex justify-content-between"><span>Diskon 5%</span><span>-${formatRibuan(struk.diskon)}</span></div>`
            : `<div class="d-flex justify-content-between"><span>Diskon 5%</span><span>0</span></div>`;

        const rincianBayar = struk.metode_bayar === 'TUNAI'
            ? `
                <div class="d-flex justify-content-between"><span>Tunai</span><span>${formatRibuan(struk.nominal_bayar)}</span></div>
                <div class="d-flex justify-content-between"><span>Kembali</span><span>${formatRibuan(struk.kembalian)}</span></div>
            `
            : `
                <div class="d-flex justify-content-between"><span>Bayar (${struk.metode_bayar})</span><span>${formatRibuan(struk.total)}</span></div>
            `;

        isiStrukKasir.innerHTML = `
            <div class="text-center fw-bold">TOKO SINAR MART</div>
            <div class="text-center" style="font-size: 11px;">Jl. Mawar No. 12, Kota Contoh</div>
            <div class="struk-garis"></div>
            <div>No &nbsp;: ${struk.no_transaksi}</div>
            <div>Tgl &nbsp;: ${struk.tanggal}</div>
            <div>Kasir: ${struk.kasir}</div>
            <div class="struk-garis"></div>
            ${barisItem}
            <div class="struk-garis"></div>
            <div class="d-flex justify-content-between"><span>Subtotal</span><span>${formatRibuan(struk.subtotal)}</span></div>
            ${barisDiskon}
            <div class="d-flex justify-content-between fw-bold"><span>TOTAL</span><span>${formatRibuan(struk.total)}</span></div>
            <div class="struk-garis"></div>
            ${rincianBayar}
            <div class="struk-garis"></div>
            <div class="text-center mt-2">Terima kasih, selamat belanja</div>
        `;

        if (modalStruk) {
            modalStruk.show();
        }
    }

    btnSimpanTransaksi.addEventListener('click', async function () {
        sembunyikanError();
        if (!shiftTerbuka || keranjang.size === 0) return;

        const metode = getMetodeTerpilih();
        const payload = {
            no_struk: inputNoStruk.value.trim() || null,
            metode_bayar: metode,
            nominal_bayar: metode === 'tunai' ? Number(inputNominalBayar.value || 0) : null,
            items: Array.from(keranjang.values()).map(it => ({
                kode_barang: it.kode,
                jumlah: it.jumlah,
            })),
        };

        btnSimpanTransaksi.disabled = true;

        try {
            const resp = await fetch("{{ route('transaksi.simpan') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}',
                },
                body: JSON.stringify(payload),
            });

            const hasil = await resp.json();

            if (!resp.ok || !hasil.success) {
                tampilkanError(hasil.message || 'Gagal menyimpan transaksi.');
                hitungTotalDanKembalian();
                return;
            }

            if (hasil.struk) {
                tampilkanStruk(hasil.struk);
            }

            keranjang.clear();
            inputNoStruk.value = '';
            inputNominalBayar.value = '';
            renderKeranjang();
        } catch (err) {
            tampilkanError('Terjadi kesalahan jaringan saat menyimpan transaksi.');
            hitungTotalDanKembalian();
        }
    });

    btnCetakStruk?.addEventListener('click', function () {
        window.print();
    });

    renderKeranjang();
});
</script>
@endsection