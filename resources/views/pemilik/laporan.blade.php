@extends('layouts.app')

@section('title', 'Laporan Pemilik — Toko Sinar Mart')
@section('page_title', 'Laporan Penjualan, Retur & Shift')

@section('content')
@php
    $periodeAktif = request('periode', $periode ?? '');
    $metodeAktif = request('metode_bayar', $metodeBayar ?? '');
    $opsiMetode = $daftarMetode ?? ['tunai' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer'];

    $rekapMarginBarang = [];
    foreach ($transaksis as $t) {
        if (in_array($t->status, ['batal', 'diduga_duplikat'], true)) {
            continue;
        }
        foreach ($t->details as $d) {
            $kode = $d->kode_barang ?? ($d->barang?->kode ?? '-');
            $nama = $d->barang?->nama ?? '-';
            $qty = (int) ($d->jumlah ?? 0);
            $hargaBeli = (int) ($d->harga_beli ?? $d->barang?->harga_beli ?? 0);
            $hargaJualItem = (int) ($d->harga_satuan ?? $d->harga_jual ?? $d->barang?->harga_jual ?? 0);
            $penjualanItem = isset($d->subtotal) ? (int) $d->subtotal : ($hargaJualItem * $qty);
            $hppItem = $hargaBeli * $qty;
            $labaKotorItem = $penjualanItem - $hppItem;

            if (!isset($rekapMarginBarang[$kode])) {
                $rekapMarginBarang[$kode] = [
                    'kode' => $kode,
                    'nama' => $nama,
                    'terjual' => 0,
                    'penjualan' => 0,
                    'hpp' => 0,
                    'laba_kotor' => 0,
                ];
            }

            $rekapMarginBarang[$kode]['terjual'] += $qty;
            $rekapMarginBarang[$kode]['penjualan'] += $penjualanItem;
            $rekapMarginBarang[$kode]['hpp'] += $hppItem;
            $rekapMarginBarang[$kode]['laba_kotor'] += $labaKotorItem;
        }
    }

    $rekapMarginBarang = collect($rekapMarginBarang)->sortByDesc('laba_kotor')->values();
    $totalLabaKotorBarang = $rekapMarginBarang->sum('laba_kotor');
@endphp

<style>
    :root {
        --brand-teal: #0F766E;
        --brand-emerald: #059669;
        --brand-teal-deep: #115E59;
        --brand-teal-soft: #F0FDFA;
        --brand-teal-border: #CCFBF1;
    }

    .laporan-card {
        background-color: #ffffff;
        border: 1px solid #E2ECEA !important;
        border-radius: 18px !important;
        box-shadow: 0 8px 24px rgba(15, 118, 110, 0.05) !important;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .laporan-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(15, 118, 110, 0.08) !important;
    }

    .laporan-input-soft {
        border-radius: 11px !important;
        border-color: #D8E6E3 !important;
        background-color: #F9FCFB !important;
        transition: all 0.15s ease;
    }

    .laporan-input-soft:focus {
        background-color: #ffffff !important;
        border-color: var(--brand-emerald) !important;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.14) !important;
    }

    .btn-filter-teal {
        background: linear-gradient(135deg, var(--brand-teal), var(--brand-emerald));
        color: #ffffff;
        border: none;
        border-radius: 10px !important;
        font-weight: 600;
        padding: 0.36rem 0.9rem;
        box-shadow: 0 5px 12px rgba(15, 118, 110, 0.2);
        transition: all 0.15s ease;
    }

    .btn-filter-teal:hover,
    .btn-filter-teal:focus {
        color: #ffffff;
        filter: brightness(1.05);
        transform: translateY(-1px);
    }

    .btn-reset-soft {
        background-color: #ffffff;
        color: #475569;
        border: 1px solid #CBD5E1;
        border-radius: 10px !important;
        font-weight: 600;
        padding: 0.36rem 0.85rem;
        transition: all 0.15s ease;
    }

    .btn-reset-soft:hover,
    .btn-reset-soft:focus {
        background-color: var(--brand-teal-soft);
        color: var(--brand-teal-deep);
        border-color: #99F6E4;
    }

    .laporan-penjualan-emerald {
        color: var(--brand-emerald) !important;
    }

    .laporan-table-shell {
        border: 1px solid #E2ECEA;
        border-radius: 15px;
        overflow: hidden;
    }

    .laporan-table-shell .table thead th {
        background-color: var(--brand-teal-soft) !important;
        color: var(--brand-teal-deep) !important;
        border-bottom: 1px solid var(--brand-teal-border) !important;
        font-weight: 700;
        padding: 0.78rem 0.9rem;
        white-space: nowrap;
    }

    .laporan-table-shell .table tbody td {
        padding: 0.78rem 0.9rem;
        border-color: #EEF4F3 !important;
    }

    .badge-lunas-soft {
        background-color: #D1FAE5 !important;
        color: #065F46 !important;
        border-radius: 999px;
        padding: 0.35em 0.68em;
        font-weight: 700;
    }

    .badge-duplikat-soft {
        background-color: #FEE2E2 !important;
        color: #B91C1C !important;
        border-radius: 999px;
        padding: 0.35em 0.68em;
        font-weight: 700;
    }

    .badge-batal-soft {
        background-color: #F1F5F9 !important;
        color: #475569 !important;
        border-radius: 999px;
        padding: 0.35em 0.68em;
        font-weight: 700;
    }

    .badge-metode-soft {
        background-color: var(--brand-teal-soft) !important;
        color: var(--brand-teal-deep) !important;
        border: 1px solid var(--brand-teal-border);
        border-radius: 999px;
        padding: 0.32em 0.65em;
        font-weight: 600;
    }

    .badge-margin-soft {
        background-color: #ECFDF5 !important;
        color: #047857 !important;
        border: 1px solid #A7F3D0;
        border-radius: 999px;
        padding: 0.3em 0.62em;
        font-weight: 700;
    }
</style>

<div class="card card-clean laporan-card mb-4">
    <div class="card-body p-4">
        <form id="formFilterLaporan" action="{{ url('/laporan') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Periode</label>
                <select name="periode" id="selectPeriode" class="form-select form-select-sm laporan-input-soft">
                    <option value="" {{ $periodeAktif === '' ? 'selected' : '' }}>Rentang Tanggal</option>
                    <option value="harian" {{ $periodeAktif === 'harian' ? 'selected' : '' }}>Harian</option>
                    <option value="mingguan" {{ $periodeAktif === 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                    <option value="bulanan" {{ $periodeAktif === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Dari Tanggal</label>
                <input type="date" name="dari" id="inputDari" value="{{ $dari }}" class="form-control form-control-sm laporan-input-soft">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" name="sampai" id="inputSampai" value="{{ $sampai }}" class="form-control form-control-sm laporan-input-soft">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Metode Bayar</label>
                <select name="metode_bayar" id="selectMetodeBayar" class="form-select form-select-sm laporan-input-soft">
                    <option value="" {{ $metodeAktif === '' ? 'selected' : '' }}>Semua Metode</option>
                    @foreach ($opsiMetode as $kodeMetode => $labelMetode)
                        <option value="{{ $kodeMetode }}" {{ strtolower((string) $metodeAktif) === strtolower((string) $kodeMetode) ? 'selected' : '' }}>
                            {{ $labelMetode }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-filter-teal w-100">Filter</button>
                <a href="{{ url('/laporan') }}" class="btn btn-sm btn-reset-soft">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 g-md-4 mb-4">
    <div class="col-md-4">
        <div class="card card-clean laporan-card laporan-stat-card h-100">
            <div class="card-body p-4">
                <div class="text-muted small fw-medium">Penjualan Lunas (Omzet)</div>
                <div class="fs-5 fw-bold laporan-penjualan-emerald mt-1">Rp{{ number_format($totalPenjualanValid, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-clean laporan-card laporan-stat-card h-100">
            <div class="card-body p-4">
                <div class="text-muted small fw-medium">Total Diskon (Lunas)</div>
                <div class="fs-5 fw-bold text-dark mt-1">Rp{{ number_format($totalDiskon, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-clean laporan-card laporan-stat-card h-100">
            <div class="card-body p-4">
                <div class="text-muted small fw-medium">Total Retur Disetujui</div>
                <div class="fs-5 fw-bold text-warning mt-1">Rp{{ number_format($totalReturDisetujui, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card card-clean laporan-card mb-4">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h6 class="fw-bold mb-0">Laporan Laba Kotor & Margin per Barang ({{ $dari }} s/d {{ $sampai }})</h6>
            <span class="badge badge-lunas-soft">Total Laba Kotor: Rp{{ number_format($totalLabaKotorBarang, 0, ',', '.') }}</span>
        </div>
        <div class="laporan-table-shell">
            <div class="table-responsive">
                <table id="tabelMarginBarang" class="table table-hover align-middle mb-0 small">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th class="text-end">Terjual</th>
                            <th class="text-end">Penjualan</th>
                            <th class="text-end">HPP / Modal</th>
                            <th class="text-end">Laba Kotor</th>
                            <th class="text-end">Margin (%)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rekapMarginBarang as $item)
                            @php
                                $persenMargin = $item['penjualan'] > 0
                                    ? ($item['laba_kotor'] / $item['penjualan']) * 100
                                    : 0;
                            @endphp
                            <tr>
                                <td class="fw-bold text-dark">{{ $item['kode'] }}</td>
                                <td>{{ $item['nama'] }}</td>
                                <td class="text-end">{{ number_format($item['terjual'], 0, ',', '.') }}</td>
                                <td class="text-end">Rp{{ number_format($item['penjualan'], 0, ',', '.') }}</td>
                                <td class="text-end">Rp{{ number_format($item['hpp'], 0, ',', '.') }}</td>
                                <td class="text-end fw-bold laporan-penjualan-emerald">Rp{{ number_format($item['laba_kotor'], 0, ',', '.') }}</td>
                                <td class="text-end">
                                    <span class="badge badge-margin-soft">{{ number_format($persenMargin, 1, ',', '.') }}%</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada data penjualan barang pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card card-clean laporan-card mb-4">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3">
            Daftar Transaksi ({{ $dari }} s/d {{ $sampai }})
            @if ($metodeAktif !== '')
                — Metode: {{ $opsiMetode[$metodeAktif] ?? strtoupper($metodeAktif) }}
            @endif
        </h6>
        <div class="laporan-table-shell">
            <div class="table-responsive">
                <table id="tabelTransaksiLaporan" class="table table-hover align-middle mb-0 small">
                    <thead>
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Kasir</th>
                            <th>Waktu</th>
                            <th>Item</th>
                            <th>Metode Bayar</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksis as $t)
                            @php
                                $noStruk = $t->no_transaksi ?? $t->no_struk ?? ('#' . $t->id);
                                $namaKasir = $t->shift?->kasir?->nama ?? $t->kasir?->nama ?? '-';
                                $waktuTransaksi = $t->waktu ?? $t->created_at;
                                $metodeRaw = $t->metode_bayar ?? $t->metode_pembayaran ?? $t->pembayaran ?? '-';
                                $metodeKey = strtolower(trim((string) $metodeRaw));
                                $labelMetodeRow = $opsiMetode[$metodeKey] ?? ($metodeRaw !== '-' && $metodeRaw !== '' ? ucfirst((string) $metodeRaw) : '-');
                            @endphp
                            <tr data-metode="{{ $metodeKey }}">
                                <td class="fw-bold text-dark">{{ $noStruk }}</td>
                                <td>{{ $namaKasir }}</td>
                                <td>{{ $waktuTransaksi ? \Carbon\Carbon::parse($waktuTransaksi)->format('d/m/Y H:i') : '-' }}</td>
                                <td>
                                    @foreach ($t->details as $d)
                                        <div>{{ $d->kode_barang }} ({{ $d->barang?->nama }}) x{{ $d->jumlah }}</div>
                                    @endforeach
                                </td>
                                <td>
                                    <span class="badge badge-metode-soft">{{ $labelMetodeRow }}</span>
                                </td>
                                <td class="text-end fw-bold text-dark">Rp{{ number_format($t->total, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    @if ($t->status === 'diduga_duplikat')
                                        <span class="badge badge-duplikat-soft">Diduga Duplikat</span>
                                    @elseif ($t->status === 'batal')
                                        <span class="badge badge-batal-soft">Batal</span>
                                    @else
                                        <span class="badge badge-lunas-soft">Lunas</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Tidak ada transaksi pada rentang tanggal ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card card-clean laporan-card">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3">Riwayat Shift Kasir</h6>
        <div class="laporan-table-shell">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Kasir</th>
                            <th>Buka</th>
                            <th>Tutup</th>
                            <th class="text-end">Modal Awal</th>
                            <th class="text-end">Uang Fisik</th>
                            <th class="text-end">Selisih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($shifts as $s)
                            <tr>
                                <td class="fw-semibold text-muted">#{{ $s->id }}</td>
                                <td>{{ $s->kasir?->nama ?? '-' }}</td>
                                <td>{{ $s->waktu_buka ? \Carbon\Carbon::parse($s->waktu_buka)->format('d/m/Y H:i') : '-' }}</td>
                                <td>{{ $s->waktu_tutup ? \Carbon\Carbon::parse($s->waktu_tutup)->format('d/m/Y H:i') : 'Terbuka' }}</td>
                                <td class="text-end">Rp{{ number_format($s->modal_awal ?? 0, 0, ',', '.') }}</td>
                                <td class="text-end">{{ !is_null($s->uang_fisik) ? 'Rp' . number_format($s->uang_fisik, 0, ',', '.') : '-' }}</td>
                                <td class="text-end {{ ($s->selisih ?? 0) !== 0 ? 'text-danger fw-semibold' : '' }}">{{ !is_null($s->selisih) ? 'Rp' . number_format($s->selisih, 0, ',', '.') : '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada data shift.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const selectPeriode = document.getElementById('selectPeriode');
        const inputDari = document.getElementById('inputDari');
        const inputSampai = document.getElementById('inputSampai');
        const selectMetode = document.getElementById('selectMetodeBayar');

        function formatDateInput(dateObj) {
            const y = dateObj.getFullYear();
            const m = String(dateObj.getMonth() + 1).padStart(2, '0');
            const d = String(dateObj.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        }

        if (selectPeriode && inputDari && inputSampai) {
            selectPeriode.addEventListener('change', function () {
                const acuan = inputSampai.value ? new Date(inputSampai.value + 'T00:00:00') : new Date();
                if (this.value === 'harian') {
                    inputDari.value = formatDateInput(acuan);
                    inputSampai.value = formatDateInput(acuan);
                } else if (this.value === 'mingguan') {
                    const mulai = new Date(acuan);
                    mulai.setDate(acuan.getDate() - 6);
                    inputDari.value = formatDateInput(mulai);
                    inputSampai.value = formatDateInput(acuan);
                } else if (this.value === 'bulanan') {
                    const mulai = new Date(acuan.getFullYear(), acuan.getMonth(), 1);
                    inputDari.value = formatDateInput(mulai);
                    inputSampai.value = formatDateInput(acuan);
                }
            });
        }

        function saringBarisMetode() {
            if (!selectMetode) return;
            const pilihan = selectMetode.value.toLowerCase();
            const rows = document.querySelectorAll('#tabelTransaksiLaporan tbody tr[data-metode]');
            rows.forEach((row) => {
                const metodeRow = (row.getAttribute('data-metode') || '').toLowerCase();
                if (!pilihan || metodeRow === pilihan) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        if (selectMetode) {
            selectMetode.addEventListener('change', saringBarisMetode);
            saringBarisMetode();
        }
    })();
</script>
@endsection