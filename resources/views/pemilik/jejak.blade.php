@extends('layouts.app')

@section('title', 'Jejak Perubahan — Toko Sinar Mart')
@section('page_title', 'Audit Log / Jejak Perubahan Sistem')

@section('content')
@php
    $formatJejakNilai = function ($raw) {
        if (is_null($raw) || $raw === '' || $raw === '-') {
            return ['-'];
        }

        $data = is_array($raw) ? $raw : json_decode((string) $raw, true);

        if (!is_array($data)) {
            return [trim((string) $raw)];
        }

        $labelMap = [
            'no_transaksi' => 'No. Transaksi',
            'no_struk' => 'No. Struk',
            'no_faktur' => 'No. Faktur',
            'kode_barang' => 'Kode Barang',
            'nama' => 'Nama',
            'kategori' => 'Kategori',
            'satuan' => 'Satuan',
            'harga_beli' => 'Harga Beli',
            'harga_jual' => 'Harga Jual',
            'stok' => 'Stok',
            'status' => 'Status',
            'status_verifikasi' => 'Status Verifikasi',
            'stok_diperbarui' => 'Stok Diperbarui',
        ];

        $statusMap = [
            'lunas' => 'Lunas',
            'diduga_duplikat' => 'Diduga Duplikat',
            'batal' => 'Batal',
            'dibatalkan' => 'Dibatalkan',
            'menunggu' => 'Menunggu',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
        ];

        $baris = [];

        $flatten = function ($arr, $prefix = '') use (&$flatten, &$baris, $labelMap, $statusMap) {
            foreach ($arr as $k => $v) {
                $keyLabel = $labelMap[$k] ?? ucwords(str_replace('_', ' ', (string) $k));
                $fullLabel = $prefix !== '' ? "{$prefix} - {$keyLabel}" : $keyLabel;

                if (is_array($v)) {
                    if (empty($v)) {
                        $baris[] = "{$fullLabel}: -";
                    } elseif (array_is_list($v)) {
                        $items = array_map(fn ($item) => is_array($item) ? json_encode($item, JSON_UNESCAPED_UNICODE) : (string) $item, $v);
                        $baris[] = "{$fullLabel}: " . implode(', ', $items);
                    } else {
                        $flatten($v, $fullLabel);
                    }
                } else {
                    $valStr = is_bool($v) ? ($v ? 'Ya' : 'Tidak') : (string) $v;
                    if (in_array((string) $k, ['status', 'status_verifikasi'], true)) {
                        $valStr = $statusMap[strtolower(trim($valStr))] ?? ucwords(str_replace('_', ' ', $valStr));
                    } elseif (in_array((string) $k, ['harga_beli', 'harga_jual', 'total'], true) && is_numeric($v)) {
                        $valStr = 'Rp' . number_format((float) $v, 0, ',', '.');
                    }
                    $baris[] = "{$fullLabel}: {$valStr}";
                }
            }
        };

        $flatten($data);

        return !empty($baris) ? $baris : ['-'];
    };
@endphp

<style>
    :root {
        --brand-teal: #0F766E;
        --brand-emerald: #059669;
        --brand-teal-deep: #115E59;
        --brand-teal-soft: #F0FDFA;
        --brand-teal-border: #CCFBF1;
    }

    .jejak-card {
        background-color: #ffffff;
        border: 1px solid #E2ECEA !important;
        border-radius: 18px !important;
        box-shadow: 0 8px 24px rgba(15, 118, 110, 0.05) !important;
    }

    .jejak-table-shell {
        border: 1px solid #E2ECEA;
        border-radius: 15px;
        overflow: hidden;
    }

    .jejak-table-shell .table thead th {
        background-color: var(--brand-teal-soft) !important;
        color: var(--brand-teal-deep) !important;
        border-bottom: 1px solid var(--brand-teal-border) !important;
        font-weight: 700;
        padding: 0.78rem 0.9rem;
        white-space: nowrap;
    }

    .jejak-table-shell .table tbody td {
        padding: 0.78rem 0.9rem;
        border-color: #EEF4F3 !important;
        vertical-align: top;
    }

    .badge-aksi-soft {
        background-color: var(--brand-teal-soft) !important;
        color: var(--brand-teal-deep) !important;
        border: 1px solid var(--brand-teal-border);
        border-radius: 999px;
        padding: 0.3em 0.65em;
        font-weight: 600;
    }

    .jejak-pill-lama {
        background-color: #F8FAFC;
        border: 1px solid #E2E8F0;
        color: #475569;
        border-radius: 8px;
        padding: 0.2rem 0.5rem;
        font-size: 0.76rem;
        display: inline-block;
        margin-bottom: 0.2rem;
    }

    .jejak-pill-baru {
        background-color: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #065F46;
        border-radius: 8px;
        padding: 0.2rem 0.5rem;
        font-size: 0.76rem;
        font-weight: 600;
        display: inline-block;
        margin-bottom: 0.2rem;
    }

    .jejak-card nav svg,
    .jejak-card .pagination svg {
        width: 14px !important;
        height: 14px !important;
    }
</style>

<div class="card card-clean jejak-card">
    <div class="card-body p-4">
        <div class="jejak-table-shell">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Tabel</th>
                            <th>Aksi</th>
                            <th>Nilai Lama</th>
                            <th>Nilai Baru</th>
                            <th>Alasan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jejak as $j)
                            @php
                                $barisLama = $formatJejakNilai($j->nilai_lama);
                                $barisBaru = $formatJejakNilai($j->nilai_baru);
                            @endphp
                            <tr>
                                <td class="text-nowrap fw-medium text-dark">{{ $j->waktu }}</td>
                                <td class="fw-bold text-dark">{{ $j->tabel }}</td>
                                <td><span class="badge badge-aksi-soft">{{ $j->aksi }}</span></td>
                                <td style="max-width: 240px;">
                                    @foreach ($barisLama as $line)
                                        <div><span class="jejak-pill-lama">{{ $line }}</span></div>
                                    @endforeach
                                </td>
                                <td style="max-width: 260px;">
                                    @foreach ($barisBaru as $line)
                                        <div><span class="jejak-pill-baru">{{ $line }}</span></div>
                                    @endforeach
                                </td>
                                <td class="text-dark">{{ $j->alasan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada catatan jejak perubahan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $jejak->links() }}
        </div>
    </div>
</div>
@endsection