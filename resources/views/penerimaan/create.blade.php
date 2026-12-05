@extends('layouts.app')

@section('title', 'Catat Penerimaan — Toko Sinar Mart')
@section('page_title', 'Catat Penerimaan Barang Baru')

@section('content')
<style>
    :root {
        --brand-teal: #0F766E;
        --brand-emerald: #059669;
        --brand-teal-deep: #115E59;
        --brand-teal-soft: #F0FDFA;
        --brand-teal-border: #CCFBF1;
    }

    .penerimaan-create-card {
        background-color: #ffffff;
        border: 1px solid #E2ECEA !important;
        border-radius: 18px !important;
        box-shadow: 0 8px 24px rgba(15, 118, 110, 0.05) !important;
    }

    .penerimaan-form-control,
    .penerimaan-form-select {
        border-radius: 11px !important;
        border-color: #D8E6E3 !important;
        background-color: #F9FCFB !important;
        transition: all 0.15s ease;
    }

    .penerimaan-form-control:focus,
    .penerimaan-form-select:focus {
        background-color: #ffffff !important;
        border-color: var(--brand-emerald) !important;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.14) !important;
    }

    .penerimaan-divider {
        border-top: 1px solid #E2ECEA;
        opacity: 1;
    }

    .btn-simpan-penerimaan {
        background: linear-gradient(135deg, var(--brand-teal), var(--brand-emerald));
        color: #ffffff;
        border: none;
        border-radius: 11px !important;
        font-weight: 600;
        padding: 0.5rem 1.2rem;
        box-shadow: 0 6px 14px rgba(15, 118, 110, 0.22);
        transition: all 0.15s ease;
    }

    .btn-simpan-penerimaan:hover,
    .btn-simpan-penerimaan:focus {
        color: #ffffff;
        filter: brightness(1.05);
        transform: translateY(-1px);
    }

    .btn-batal-penerimaan {
        background-color: #ffffff;
        color: #475569;
        border: 1px solid #CBD5E1;
        border-radius: 11px !important;
        font-weight: 600;
        padding: 0.5rem 1.1rem;
        transition: all 0.15s ease;
    }

    .btn-batal-penerimaan:hover,
    .btn-batal-penerimaan:focus {
        background-color: var(--brand-teal-soft);
        color: var(--brand-teal-deep);
        border-color: #99F6E4;
    }
</style>

<div class="card card-clean penerimaan-create-card">
    <div class="card-body p-4">
        <form action="{{ route('penerimaan.store') }}" method="POST">
            @csrf
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">No. Faktur</label>
                    <input type="text" name="no_faktur" value="{{ old('no_faktur') }}" class="form-control penerimaan-form-control" placeholder="FKT-20261205-002" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Pemasok</label>
                    <select name="pemasok_id" class="form-select penerimaan-form-select" required>
                        <option value="">-- Pilih Pemasok --</option>
                        @foreach ($pemasoks as $pemasok)
                            <option value="{{ $pemasok->id }}" {{ old('pemasok_id') == $pemasok->id ? 'selected' : '' }}>
                                {{ $pemasok->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Tanggal Penerimaan</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" class="form-control penerimaan-form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Status Pembayaran</label>
                    <select name="status_bayar" id="statusBayar" class="form-select penerimaan-form-select" required>
                        <option value="tunai" {{ old('status_bayar') === 'tunai' ? 'selected' : '' }}>Tunai</option>
                        <option value="utang" {{ old('status_bayar') === 'utang' ? 'selected' : '' }}>Utang (Tempo)</option>
                    </select>
                </div>
                <div class="col-md-4" id="jatuhTempoBox">
                    <label class="form-label small fw-semibold">Jatuh Tempo (Jika Utang)</label>
                    <input type="date" name="jatuh_tempo" value="{{ old('jatuh_tempo') }}" class="form-control penerimaan-form-control">
                </div>
            </div>

            <hr class="my-4 penerimaan-divider">
            <h6 class="fw-bold mb-3">Detail Item Barang (Baris 1)</h6>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Barang</label>
                    <select name="kode_barang[]" class="form-select penerimaan-form-select" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach ($barangs as $b)
                            <option value="{{ $b->kode }}">{{ $b->kode }} — {{ $b->nama }} ({{ $b->satuan }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Jml Faktur</label>
                    <input type="number" name="jumlah_faktur[]" value="{{ old('jumlah_faktur.0', 1) }}" min="1" class="form-control penerimaan-form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Jml Baik</label>
                    <input type="number" name="jumlah_baik[]" value="{{ old('jumlah_baik.0', 0) }}" min="0" class="form-control penerimaan-form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Jml Rusak</label>
                    <input type="number" name="jumlah_rusak[]" value="{{ old('jumlah_rusak.0', 0) }}" min="0" class="form-control penerimaan-form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Catatan</label>
                    <input type="text" name="catatan[]" value="{{ old('catatan.0') }}" class="form-control penerimaan-form-control" placeholder="Opsional">
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('penerimaan.index') }}" class="btn btn-batal-penerimaan">Batal</a>
                <button type="submit" class="btn btn-simpan-penerimaan">Simpan Penerimaan</button>
            </div>
        </form>
    </div>
</div>

<script>
    const statusBayar = document.getElementById('statusBayar');
    const jatuhTempoBox = document.getElementById('jatuhTempoBox');
    function toggleTempo() {
        jatuhTempoBox.style.display = statusBayar.value === 'utang' ? 'block' : 'none';
    }
    statusBayar.addEventListener('change', toggleTempo);
    toggleTempo();
</script>
@endsection