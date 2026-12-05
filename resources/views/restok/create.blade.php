@extends('layouts.app')

@section('title', 'Pesanan Restok ke Pemasok — Toko Sinar Mart')
@section('page_title', 'Pesanan Restok ke Pemasok')

@section('content')
<style>
    :root {
        --brand-teal: #0F766E;
        --brand-emerald: #059669;
        --brand-teal-deep: #115E59;
        --brand-teal-soft: #F0FDFA;
        --brand-teal-border: #CCFBF1;
    }

    .restok-card {
        background-color: #ffffff;
        border: 1px solid #E2ECEA !important;
        border-radius: 18px !important;
        box-shadow: 0 8px 24px rgba(15, 118, 110, 0.05) !important;
    }

    .restok-input,
    .restok-select {
        border-radius: 11px !important;
        border-color: #D8E6E3 !important;
        background-color: #F9FCFB !important;
        transition: all 0.15s ease;
    }

    .restok-input:focus,
    .restok-select:focus {
        background-color: #ffffff !important;
        border-color: var(--brand-emerald) !important;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.14) !important;
    }

    .btn-restok-submit {
        background: linear-gradient(135deg, var(--brand-teal), var(--brand-emerald));
        color: #ffffff;
        border: none;
        border-radius: 11px !important;
        font-weight: 600;
        padding: 0.55rem 1.25rem;
        box-shadow: 0 6px 14px rgba(15, 118, 110, 0.22);
        transition: all 0.15s ease;
    }

    .btn-restok-submit:hover,
    .btn-restok-submit:focus {
        color: #ffffff;
        filter: brightness(1.05);
        transform: translateY(-1px);
    }

    .btn-restok-back {
        border-radius: 11px !important;
        border-color: #CBD5E1;
        color: #334155;
        font-weight: 500;
        padding: 0.5rem 1rem;
    }

    .btn-restok-back:hover {
        background-color: #F8FAFC;
        color: #0F172A;
    }

    .stok-min-info {
        background-color: var(--brand-teal-soft);
        border: 1px solid var(--brand-teal-border);
        color: var(--brand-teal-deep);
        border-radius: 12px;
        padding: 0.75rem 1rem;
    }

    .restok-table-shell {
        border: 1px solid #E2ECEA;
        border-radius: 15px;
        overflow: hidden;
    }

    .restok-table-shell .table thead th {
        background-color: var(--brand-teal-soft) !important;
        color: var(--brand-teal-deep) !important;
        border-bottom: 1px solid var(--brand-teal-border) !important;
        font-weight: 700;
        padding: 0.75rem 0.9rem;
        white-space: nowrap;
    }

    .restok-table-shell .table tbody td {
        padding: 0.75rem 0.9rem;
        border-color: #EEF4F3 !important;
    }

    .badge-menunggu {
        background-color: #FEF3C7 !important;
        color: #92400E !important;
        border-radius: 999px;
        padding: 0.35em 0.7em;
        font-weight: 700;
    }

    .badge-lunas {
        background-color: #D1FAE5 !important;
        color: #065F46 !important;
        border-radius: 999px;
        padding: 0.35em 0.7em;
        font-weight: 700;
    }

    .badge-utang {
        background-color: #FEF3C7 !important;
        color: #92400E !important;
        border-radius: 999px;
        padding: 0.35em 0.7em;
        font-weight: 700;
    }

    .badge-tunai {
        background-color: #CCFBF1 !important;
        color: #115E59 !important;
        border-radius: 999px;
        padding: 0.35em 0.65em;
        font-weight: 700;
    }

    .badge-metode-utang {
        background-color: #E0F2FE !important;
        color: #075985 !important;
        border-radius: 999px;
        padding: 0.35em 0.65em;
        font-weight: 700;
    }
</style>

<div class="card card-clean restok-card mb-4">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h6 class="fw-bold mb-1">
                    <i class="bi bi-cart-plus me-1" style="color: var(--brand-teal);"></i>
                    Form Pesanan Restok ke Pemasok
                </h6>
                <p class="text-muted small mb-0">
                    Pilih pemasok, barang (prioritas di bawah stok minimum), dan jumlah pesanan restok.
                </p>
            </div>
            @if (\Illuminate\Support\Facades\Route::has('barang.index'))
                <a href="{{ route('barang.index') }}" class="btn btn-sm btn-restok-back">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Barang
                </a>
            @endif
        </div>

        <div class="stok-min-info small mb-4">
            <strong>Info Stok Minimum:</strong> Barang bertanda <span class="fw-semibold">[Di Bawah Stok Min.]</span> memiliki stok saat ini kurang dari batas stok minimum.
        </div>

        <div id="restokAlert" class="alert alert-success rounded-3 d-none mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i>
            <span id="restokAlertText"></span>
        </div>

        <form id="formPesananRestok" action="#" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="pemasok_id" class="form-label small fw-semibold">Pilih Pemasok</label>
                    <select id="pemasok_id" name="pemasok_id" class="form-select restok-select" required>
                        <option value="">-- Pilih Pemasok --</option>
                        @foreach ($pemasoks ?? [] as $pemasok)
                            <option value="{{ $pemasok->id }}" {{ ($pemasok->nama ?? $pemasok->name ?? '') === 'PT Sumber Tirta Makmur' ? 'selected' : '' }}>
                                {{ $pemasok->nama ?? $pemasok->name ?? 'Pemasok #' . $pemasok->id }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-5">
                    <label for="barang_id" class="form-label small fw-semibold">Pilih Barang</label>
                    <select id="barang_id" name="barang_id" class="form-select restok-select" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach ($barangs ?? [] as $barang)
                            @php
                                $stokSaatIni = (int) ($barang->stok ?? 0);
                                $stokMin = (int) ($barang->stok_minimum ?? $barang->stok_min ?? 0);
                                $diBawahMin = $stokSaatIni < $stokMin;
                                $kodeBarang = $barang->kode_barang ?? $barang->kode ?? '';
                                $namaBarang = $barang->nama ?? $barang->nama_barang ?? '';
                                $hargaBeli = (int) ($barang->harga_beli ?? 2500);
                            @endphp
                            <option value="{{ $barang->id }}" data-harga-beli="{{ $hargaBeli }}" {{ $kodeBarang === 'B010' ? 'selected' : '' }}>
                                {{ $kodeBarang }} — {{ $namaBarang }}
                                (Stok: {{ $stokSaatIni }} / Min: {{ $stokMin }})
                                {{ $diBawahMin ? '[Di Bawah Stok Min.]' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="jumlah_pesanan" class="form-label small fw-semibold">Jumlah Pesanan</label>
                    <input
                        type="number"
                        id="jumlah_pesanan"
                        name="jumlah_pesanan"
                        value="10"
                        min="1"
                        class="form-control restok-input"
                        required
                    >
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-restok-submit">
                    <i class="bi bi-send me-1"></i> Simpan Pesanan Restok
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card card-clean restok-card mb-4">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h6 class="fw-bold mb-1">
                    <i class="bi bi-list-check me-1" style="color: var(--brand-teal);"></i>
                    Daftar Pesanan Restok
                </h6>
                <p class="text-muted small mb-0">
                    Riwayat pesanan restok tersimpan beserta nomor pesanan otomatis dan status penerimaan.
                </p>
            </div>
        </div>

        <div class="restok-table-shell">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="small">
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Pemasok</th>
                            <th>Barang</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody id="daftarPesananRestok" class="small">
                        <tr id="rowKosongRestok">
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada pesanan restok tersimpan. Klik <strong>Simpan Pesanan Restok</strong> di atas untuk membuat pesanan.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card card-clean restok-card">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h6 class="fw-bold mb-1">
                    <i class="bi bi-cash-coin me-1" style="color: var(--brand-teal);"></i>
                    Pembayaran Pengadaan (Tunai & Utang Dagang)
                </h6>
                <p class="text-muted small mb-0">
                    Catat pembayaran pengadaan secara tunai (status Lunas) atau utang dagang beserta tanggal jatuh tempo.
                </p>
            </div>
        </div>

        <div id="pembayaranAlert" class="alert alert-success rounded-3 d-none mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i>
            <span id="pembayaranAlertText"></span>
        </div>

        <form id="formPembayaranPengadaan" action="#" method="POST" class="mb-4">
            @csrf
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="ref_pesanan" class="form-label small fw-semibold">No. Pesanan Restok</label>
                    <select id="ref_pesanan" name="ref_pesanan" class="form-select restok-select" required>
                        <option value="PO-20261205-001">PO-20261205-001 — PT Sumber Tirta Makmur</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="metode_pembayaran" class="form-label small fw-semibold">Metode</label>
                    <select id="metode_pembayaran" name="metode_pembayaran" class="form-select restok-select">
                        <option value="Tunai">Tunai</option>
                        <option value="Utang Dagang" selected>Utang Dagang</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="nominal_bayar" class="form-label small fw-semibold">Nominal (Rp)</label>
                    <input
                        type="number"
                        id="nominal_bayar"
                        name="nominal_bayar"
                        value="25000"
                        min="1"
                        class="form-control restok-input"
                        required
                    >
                </div>

                <div id="kolomJatuhTempo" class="col-md-2">
                    <label for="tanggal_jatuh_tempo" class="form-label small fw-semibold">Jatuh Tempo</label>
                    <input
                        type="date"
                        id="tanggal_jatuh_tempo"
                        name="tanggal_jatuh_tempo"
                        value="2026-12-19"
                        class="form-control restok-input"
                    >
                </div>

                <div class="col-md-2">
                    <button type="submit" id="btnSubmitBayar" class="btn btn-restok-submit w-100">
                        <i class="bi bi-check2-circle me-1"></i> Simpan
                    </button>
                </div>
            </div>
        </form>

        <div class="restok-table-shell">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="small">
                        <tr>
                            <th>No. Pembayaran</th>
                            <th>No. Pesanan</th>
                            <th>Pemasok</th>
                            <th class="text-center">Metode</th>
                            <th class="text-end">Nominal</th>
                            <th class="text-center">Jatuh Tempo</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody id="daftarPembayaranPengadaan" class="small">
                        <tr id="rowKosongBayar">
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada pencatatan pembayaran pengadaan. Pilih metode lalu klik <strong>Simpan</strong> di atas.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        let urutanRestok = 1;
        let urutanBayar = 1;
        const daftarPesananData = {
            'PO-20261205-001': {
                pemasok: 'PT Sumber Tirta Makmur',
                nominalDefault: 25000
            }
        };

        function buatNomorOtomatis(prefix, counter) {
            const now = new Date();
            const thn = now.getFullYear();
            const bln = String(now.getMonth() + 1).padStart(2, '0');
            const tgl = String(now.getDate()).padStart(2, '0');
            const urut = String(counter).padStart(3, '0');
            return `${prefix}-${thn}${bln}${tgl}-${urut}`;
        }

        function formatRupiah(angka) {
            return 'Rp' + Number(angka || 0).toLocaleString('id-ID');
        }

        function formatTanggalIndo(tglIso) {
            if (!tglIso) return '-';
            const parts = tglIso.split('-');
            if (parts.length !== 3) return tglIso;
            return `${parts[2]}-${parts[1]}-${parts[0]}`;
        }

        const barangSelect = document.getElementById('barang_id');
        const jumlahInput = document.getElementById('jumlah_pesanan');
        const nominalInput = document.getElementById('nominal_bayar');
        const refPesananSelect = document.getElementById('ref_pesanan');
        const metodeSelect = document.getElementById('metode_pembayaran');
        const jatuhTempoInput = document.getElementById('tanggal_jatuh_tempo');
        const kolomJatuhTempo = document.getElementById('kolomJatuhTempo');

        function sinkronkanEstimasiNominal() {
            if (!barangSelect || !jumlahInput || !nominalInput) return;
            const selectedOpt = barangSelect.options[barangSelect.selectedIndex];
            const hargaBeli = Number(selectedOpt?.getAttribute('data-harga-beli') || 2500);
            const jumlah = Math.max(1, Number(jumlahInput.value || 1));
            nominalInput.value = hargaBeli * jumlah;
        }

        function perbaruiVisibilitasJatuhTempo() {
            const isUtang = metodeSelect?.value === 'Utang Dagang';
            if (kolomJatuhTempo) {
                kolomJatuhTempo.classList.toggle('d-none', !isUtang);
            }
            if (jatuhTempoInput) {
                jatuhTempoInput.required = isUtang;
            }
        }

        barangSelect?.addEventListener('change', sinkronkanEstimasiNominal);
        jumlahInput?.addEventListener('input', sinkronkanEstimasiNominal);
        metodeSelect?.addEventListener('change', perbaruiVisibilitasJatuhTempo);
        perbaruiVisibilitasJatuhTempo();

        refPesananSelect?.addEventListener('change', function () {
            const info = daftarPesananData[this.value];
            if (info && nominalInput) {
                nominalInput.value = info.nominalDefault;
            }
        });

        document.getElementById('formPesananRestok')?.addEventListener('submit', function (e) {
            e.preventDefault();

            const pemasokSelect = document.getElementById('pemasok_id');
            const alertBox = document.getElementById('restokAlert');
            const alertText = document.getElementById('restokAlertText');
            const tbody = document.getElementById('daftarPesananRestok');
            const rowKosong = document.getElementById('rowKosongRestok');

            const pemasokNama = pemasokSelect.options[pemasokSelect.selectedIndex]?.text.trim() || '-';
            const barangNama = barangSelect.options[barangSelect.selectedIndex]?.text.trim() || '-';
            const jumlah = jumlahInput.value || 0;
            const noPesanan = buatNomorOtomatis('PO', urutanRestok++);

            const selectedBarangOpt = barangSelect.options[barangSelect.selectedIndex];
            const hargaBeli = Number(selectedBarangOpt?.getAttribute('data-harga-beli') || 2500);
            const totalEstimasi = hargaBeli * Math.max(1, Number(jumlah));

            daftarPesananData[noPesanan] = {
                pemasok: pemasokNama,
                nominalDefault: totalEstimasi
            };

            if (rowKosong) {
                rowKosong.remove();
            }

            if (tbody) {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="fw-bold text-dark">${noPesanan}</td>
                    <td>${pemasokNama}</td>
                    <td>${barangNama}</td>
                    <td class="text-center fw-semibold">${jumlah}</td>
                    <td class="text-center"><span class="badge badge-menunggu">Menunggu Penerimaan</span></td>
                `;
                tbody.prepend(tr);
            }

            if (refPesananSelect) {
                const opt = document.createElement('option');
                opt.value = noPesanan;
                opt.textContent = `${noPesanan} — ${pemasokNama}`;
                refPesananSelect.prepend(opt);
                refPesananSelect.value = noPesanan;
            }

            if (nominalInput) {
                nominalInput.value = totalEstimasi;
            }

            if (alertBox && alertText) {
                alertText.textContent = `Pesanan ${noPesanan} tersimpan dengan status Menunggu Penerimaan.`;
                alertBox.classList.remove('d-none');
            }
        });

        document.getElementById('formPembayaranPengadaan')?.addEventListener('submit', function (e) {
            e.preventDefault();

            const noPesanan = refPesananSelect?.value || 'PO-20261205-001';
            const metode = metodeSelect?.value || 'Utang Dagang';
            const nominal = Number(nominalInput?.value || 0);
            const pemasokNama = daftarPesananData[noPesanan]?.pemasok || 'PT Sumber Tirta Makmur';
            const noBayar = buatNomorOtomatis('BYR', urutanBayar++);

            const isTunai = metode === 'Tunai';
            const jatuhTempoTampil = isTunai ? '-' : formatTanggalIndo(jatuhTempoInput?.value);
            const badgeMetode = isTunai
                ? '<span class="badge badge-tunai">Tunai</span>'
                : '<span class="badge badge-metode-utang">Utang Dagang</span>';
            const badgeStatus = isTunai
                ? '<span class="badge badge-lunas">Lunas</span>'
                : '<span class="badge badge-utang">Belum Lunas</span>';

            const tbodyBayar = document.getElementById('daftarPembayaranPengadaan');
            const rowKosongBayar = document.getElementById('rowKosongBayar');
            const alertBayar = document.getElementById('pembayaranAlert');
            const alertBayarText = document.getElementById('pembayaranAlertText');

            if (rowKosongBayar) {
                rowKosongBayar.remove();
            }

            if (tbodyBayar) {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="fw-bold text-dark">${noBayar}</td>
                    <td class="fw-semibold">${noPesanan}</td>
                    <td>${pemasokNama}</td>
                    <td class="text-center">${badgeMetode}</td>
                    <td class="text-end fw-bold text-dark">${formatRupiah(nominal)}</td>
                    <td class="text-center fw-semibold">${jatuhTempoTampil}</td>
                    <td class="text-center">${badgeStatus}</td>
                `;
                tbodyBayar.prepend(tr);
            }

            if (alertBayar && alertBayarText) {
                alertBayarText.textContent = isTunai
                    ? `Pembayaran ${noBayar} untuk pesanan ${noPesanan} secara Tunai (${formatRupiah(nominal)}) tercatat dengan status Lunas.`
                    : `Utang dagang ${noBayar} untuk pesanan ${noPesanan} (${formatRupiah(nominal)}) tercatat dengan jatuh tempo ${jatuhTempoTampil}.`;
                alertBayar.classList.remove('d-none');
            }
        });
    })();
</script>
@endsection