@extends('layouts.app')

@section('title', 'Status Transaksi — Toko Sinar Mart')
@section('page_title', 'Pemantauan & Penanganan Status Transaksi')

@section('content')
<style>
    :root {
        --brand-teal: #0F766E;
        --brand-emerald: #059669;
        --brand-teal-deep: #115E59;
        --brand-teal-soft: #F0FDFA;
        --brand-teal-border: #CCFBF1;
    }

    .status-trx-card {
        background-color: #ffffff;
        border: 1px solid #E2ECEA !important;
        border-radius: 18px !important;
        box-shadow: 0 8px 24px rgba(15, 118, 110, 0.05) !important;
    }

    .status-trx-shell {
        border: 1px solid #E2ECEA;
        border-radius: 15px;
        overflow: hidden;
    }

    .status-trx-shell .table thead th {
        background-color: var(--brand-teal-soft) !important;
        color: var(--brand-teal-deep) !important;
        border-bottom: 1px solid var(--brand-teal-border) !important;
        font-weight: 700;
        padding: 0.78rem 0.9rem;
        white-space: nowrap;
    }

    .status-trx-shell .table tbody td {
        padding: 0.78rem 0.9rem;
        border-color: #EEF4F3 !important;
    }

    .input-alasan-soft {
        border-radius: 9px !important;
        border-color: #CBD5E1 !important;
        background-color: #F9FCFB !important;
        font-size: 0.8rem;
    }

    .input-alasan-soft:focus {
        background-color: #ffffff !important;
        border-color: var(--brand-emerald) !important;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.14) !important;
    }

    .input-alasan-error {
        border-color: #DC2626 !important;
        background-color: #FEF2F2 !important;
    }

    .btn-simpan-teal {
        background: linear-gradient(135deg, var(--brand-teal), var(--brand-emerald));
        color: #ffffff;
        border: none;
        border-radius: 9px !important;
        font-weight: 600;
        padding: 0.32rem 0.78rem;
        box-shadow: 0 4px 10px rgba(15, 118, 110, 0.18);
    }

    .btn-simpan-teal:hover,
    .btn-simpan-teal:focus {
        color: #ffffff;
        filter: brightness(1.05);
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
</style>

<div id="alertPenolakanAlasan" class="alert alert-danger d-none align-items-center justify-content-between mb-3" role="alert" style="border-radius: 12px;">
    <div>
        <strong>Penolakan Penyimpanan:</strong> <span id="teksPenolakanAlasan">Alasan penandaan wajib diisi sebelum mengubah status transaksi.</span>
    </div>
    <button type="button" class="btn-close" id="tutupAlertAlasan" aria-label="Tutup"></button>
</div>

@if ($errors->any())
    <div class="alert alert-danger mb-3" role="alert" style="border-radius: 12px;">
        <strong>Penolakan Penyimpanan:</strong> {{ $errors->first() }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger mb-3" role="alert" style="border-radius: 12px;">
        <strong>Penolakan Penyimpanan:</strong> {{ session('error') }}
    </div>
@endif

<div class="card card-clean status-trx-card">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h6 class="fw-bold mb-0">Seluruh Transaksi Kasir</h6>
            <span class="text-muted small">Isi <strong>Alasan Penandaan</strong> lalu klik <strong>Simpan</strong> (wajib diisi jika status diubah / ditandai).</span>
        </div>

        <div class="status-trx-shell">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead>
                        <tr>
                            <th>No. Struk</th>
                            <th>Kasir</th>
                            <th>Waktu</th>
                            <th>Item</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Form Penandaan & Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksis as $t)
                            @php
                                $noStruk = $t->no_transaksi ?? $t->no_struk ?? ('#' . $t->id);
                                $namaKasir = $t->shift?->kasir?->nama ?? $t->shift?->pengguna?->nama ?? $t->kasir?->nama ?? '-';
                                $waktuTransaksi = $t->waktu ?? $t->waktu_transaksi ?? $t->created_at;
                                $alasanAwal = $t->alasan_penandaan ?? $t->alasan ?? $t->catatan_duplikat ?? '';
                            @endphp
                            <tr class="{{ $t->status === 'diduga_duplikat' ? 'table-warning' : '' }}">
                                <td class="fw-bold text-dark">{{ $noStruk }}</td>
                                <td>{{ $namaKasir }}</td>
                                <td>{{ $waktuTransaksi ? \Carbon\Carbon::parse($waktuTransaksi)->format('d/m/Y H:i') : '-' }}</td>
                                <td>
                                    @foreach ($t->details as $d)
                                        <div>{{ $d->kode_barang }} ({{ $d->barang?->nama }}) x{{ $d->jumlah }}</div>
                                    @endforeach
                                </td>
                                <td class="text-end fw-bold text-dark">Rp{{ number_format($t->total, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    @if ($t->status === 'diduga_duplikat')
                                        <span class="badge badge-duplikat-soft">Diduga Duplikat</span>
                                        @if (!empty($t->catatan_duplikat))
                                            <div class="text-muted mt-1" style="font-size: 0.72rem;">{{ $t->catatan_duplikat }}</div>
                                        @endif
                                    @elseif ($t->status === 'batal' || $t->status === 'dibatalkan')
                                        <span class="badge badge-batal-soft">Batal</span>
                                    @else
                                        <span class="badge badge-lunas-soft">Lunas</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('transaksi.status', $t->id) }}" method="POST" class="form-penandaan-status d-inline-flex flex-column align-items-end gap-1" data-struk="{{ $noStruk }}" data-status-awal="{{ $t->status }}">
                                        @csrf
                                        @method('PATCH')
                                        <div class="d-flex gap-1 justify-content-end">
                                            <select name="status" class="form-select form-select-sm select-status-trx input-alasan-soft" style="width: 150px;">
                                                <option value="lunas" {{ $t->status === 'lunas' ? 'selected' : '' }}>Lunas</option>
                                                <option value="diduga_duplikat" {{ $t->status === 'diduga_duplikat' ? 'selected' : '' }}>Diduga Duplikat</option>
                                                <option value="batal" {{ $t->status === 'batal' ? 'selected' : '' }}>Batal</option>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-simpan-teal">Simpan</button>
                                        </div>
                                        <input
                                            type="text"
                                            name="alasan"
                                            value="{{ old('alasan', $alasanAwal) }}"
                                            placeholder="Alasan penandaan (wajib diisi)..."
                                            class="form-control form-control-sm input-alasan-trx input-alasan-soft"
                                            style="width: 228px;"
                                        >
                                        <div class="invalid-alasan-msg text-danger d-none" style="font-size: 0.72rem; font-weight: 600;">
                                            Alasan penandaan wajib diisi!
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada data transaksi.</td>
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
        const alertBox = document.getElementById('alertPenolakanAlasan');
        const alertText = document.getElementById('teksPenolakanAlasan');
        const btnClose = document.getElementById('tutupAlertAlasan');

        if (btnClose && alertBox) {
            btnClose.addEventListener('click', function () {
                alertBox.classList.add('d-none');
                alertBox.classList.remove('d-flex');
            });
        }

        document.querySelectorAll('.form-penandaan-status').forEach((form) => {
            const selectStatus = form.querySelector('.select-status-trx');
            const inputAlasan = form.querySelector('.input-alasan-trx');
            const errorMsg = form.querySelector('.invalid-alasan-msg');
            const struk = form.getAttribute('data-struk') || 'transaksi';

            form.addEventListener('submit', function (e) {
                const alasanVal = inputAlasan ? inputAlasan.value.trim() : '';

                if (alasanVal === '') {
                    e.preventDefault();
                    if (inputAlasan) {
                        inputAlasan.classList.add('input-alasan-error');
                        inputAlasan.focus();
                    }
                    if (errorMsg) {
                        errorMsg.classList.remove('d-none');
                    }
                    if (alertBox && alertText) {
                        alertText.textContent = `Penandaan pada ${struk} ditolak karena kolom alasan masih kosong.`;
                        alertBox.classList.remove('d-none');
                        alertBox.classList.add('d-flex');
                        alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }
                } else {
                    if (inputAlasan) {
                        inputAlasan.classList.remove('input-alasan-error');
                    }
                    if (errorMsg) {
                        errorMsg.classList.add('d-none');
                    }
                }
            });

            if (inputAlasan) {
                inputAlasan.addEventListener('input', function () {
                    if (this.value.trim() !== '') {
                        this.classList.remove('input-alasan-error');
                        if (errorMsg) {
                            errorMsg.classList.add('d-none');
                        }
                    }
                });
            }

            if (selectStatus && inputAlasan) {
                selectStatus.addEventListener('change', function () {
                    if (this.value === 'diduga_duplikat' && inputAlasan.value.trim() === '') {
                        inputAlasan.focus();
                    }
                });
            }
        });
    })();
</script>
@endsection