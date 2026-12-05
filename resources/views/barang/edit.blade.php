@extends('layouts.app')

@section('title', 'Ubah Barang — Toko Sinar Mart')
@section('page_title', 'Ubah Data Barang: ' . $barang->kode)

@section('content')
<style>
    :root {
        --brand-teal: #0F766E;
        --brand-emerald: #059669;
        --brand-teal-deep: #115E59;
        --brand-teal-soft: #F0FDFA;
    }

    .edit-barang-card {
        max-width: 720px;
        background-color: #ffffff;
        border: 1px solid #E2ECEA !important;
        border-radius: 18px !important;
        box-shadow: 0 8px 24px rgba(15, 118, 110, 0.05) !important;
    }

    .form-label-soft {
        font-size: 0.8rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.35rem;
    }

    .input-soft {
        border-radius: 11px !important;
        border-color: #D8E6E3 !important;
        background-color: #F9FCFB !important;
        padding: 0.52rem 0.8rem !important;
        font-size: 0.92rem;
        transition: all 0.15s ease;
    }

    .input-soft:focus {
        background-color: #ffffff !important;
        border-color: var(--brand-emerald) !important;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.14) !important;
    }

    .input-readonly-soft {
        border-radius: 11px !important;
        border-color: #E2E8F0 !important;
        background-color: #F1F5F9 !important;
        color: #475569 !important;
        font-weight: 600;
        padding: 0.52rem 0.8rem !important;
        font-size: 0.92rem;
    }

    .btn-batal-soft {
        border-radius: 11px !important;
        background-color: #F8FAFC;
        color: #475569;
        border: 1px solid #CBD5E1;
        font-weight: 600;
        padding: 0.48rem 1rem;
        transition: all 0.15s ease;
    }

    .btn-batal-soft:hover,
    .btn-batal-soft:focus {
        background-color: var(--brand-teal-soft);
        color: var(--brand-teal-deep);
        border-color: #99F6E4;
    }

    .btn-perbarui-teal {
        border-radius: 11px !important;
        background: linear-gradient(135deg, var(--brand-teal), var(--brand-emerald));
        color: #ffffff;
        border: none;
        font-weight: 600;
        padding: 0.5rem 1.15rem;
        box-shadow: 0 6px 14px rgba(15, 118, 110, 0.22);
        transition: all 0.15s ease;
    }

    .btn-perbarui-teal:hover,
    .btn-perbarui-teal:focus {
        color: #ffffff;
        filter: brightness(1.05);
        transform: translateY(-1px);
    }
</style>

<div class="card card-clean edit-barang-card">
    <div class="card-body p-4 p-md-4">
        <form action="{{ route('barang.update', $barang->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label form-label-soft">Kode Barang</label>
                    <input type="text" value="{{ $barang->kode }}" class="form-control input-readonly-soft" readonly>
                </div>
                <div class="col-md-8">
                    <label class="form-label form-label-soft">Nama Barang</label>
                    <input type="text" name="nama" value="{{ old('nama', $barang->nama) }}" class="form-control input-soft" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label form-label-soft">Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori', $barang->kategori) }}" class="form-control input-soft">
                </div>
                <div class="col-md-6">
                    <label class="form-label form-label-soft">Satuan</label>
                    <input type="text" name="satuan" value="{{ old('satuan', $barang->satuan) }}" class="form-control input-soft" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label form-label-soft">Harga Beli (Rp)</label>
                    <input type="number" name="harga_beli" value="{{ old('harga_beli', $barang->harga_beli) }}" min="0" class="form-control input-soft" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label form-label-soft">Harga Jual (Rp)</label>
                    <input type="number" name="harga_jual" value="{{ old('harga_jual', $barang->harga_jual) }}" min="0" class="form-control input-soft" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label form-label-soft">Stok</label>
                    <input type="number" name="stok" value="{{ old('stok', $barang->stok) }}" min="0" class="form-control input-soft" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label form-label-soft">Batas Stok Minimum</label>
                    <input type="number" name="stok_minimum" value="{{ old('stok_minimum', $barang->stok_minimum) }}" min="0" class="form-control input-soft" required>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('barang.index') }}" class="btn btn-batal-soft">Batal</a>
                <button type="submit" class="btn btn-perbarui-teal">Perbarui Barang</button>
            </div>
        </form>
    </div>
</div>
@endsection