<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\JejakPerubahan;
use App\Models\Penerimaan;
use App\Models\Retur;
use App\Models\Shift;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PemilikController extends Controller
{
    public function dashboard()
    {
        $totalBarangAktif = Barang::where('aktif', true)->count();
        $stokMenipis = Barang::where('aktif', true)->whereColumn('stok', '<', 'stok_minimum')->count();
        $menungguVerifikasiPenerimaan = Penerimaan::where('status_verifikasi', 'menunggu')->count();
        $menungguPersetujuanRetur = Retur::where('status', 'menunggu')->count();
        $transaksiDidugaDuplikat = Transaksi::where('status', 'diduga_duplikat')->count();
        $penjualanValid = Transaksi::where('status', 'lunas')->sum('total');

        $daftarMenipis = Barang::where('aktif', true)
            ->whereColumn('stok', '<', 'stok_minimum')
            ->orderBy('kode')
            ->get();

        return view('pemilik.dashboard', compact(
            'totalBarangAktif',
            'stokMenipis',
            'menungguVerifikasiPenerimaan',
            'menungguPersetujuanRetur',
            'transaksiDidugaDuplikat',
            'penjualanValid',
            'daftarMenipis'
        ));
    }

    public function verifikasiPenerimaan(Request $request, Penerimaan $penerimaan)
    {
        $data = $request->validate([
            'status_verifikasi' => ['required', 'in:disetujui,ditolak'],
        ]);

        if ($penerimaan->status_verifikasi !== 'menunggu') {
            return back()->with('error', 'Faktur penerimaan ini sudah diverifikasi sebelumnya.');
        }

        DB::transaction(function () use ($data, $penerimaan) {
            $penerimaan->load('details');
            $stokDiperbarui = [];

            if ($data['status_verifikasi'] === 'disetujui') {
                foreach ($penerimaan->details as $detail) {
                    $barang = Barang::where('kode', $detail->kode_barang)->first();
                    if ($barang && (int) $detail->jumlah_baik > 0) {
                        $stokLama = $barang->stok;
                        $barang->increment('stok', (int) $detail->jumlah_baik);
                        $stokDiperbarui[$barang->kode] = [
                            'dari' => $stokLama,
                            'ke' => $stokLama + (int) $detail->jumlah_baik,
                            'rusak_diabaikan' => (int) $detail->jumlah_rusak,
                        ];
                    }
                }
            }

            $nilaiLama = ['status_verifikasi' => $penerimaan->status_verifikasi];

            $penerimaan->update([
                'status_verifikasi' => $data['status_verifikasi'],
                'diverifikasi_oleh' => auth()->id(),
            ]);

            JejakPerubahan::create([
                'waktu' => now(),
                'pengguna_id' => auth()->id(),
                'tabel' => 'penerimaan',
                'aksi' => 'verifikasi_' . $data['status_verifikasi'],
                'nilai_lama' => json_encode($nilaiLama),
                'nilai_baru' => json_encode([
                    'no_faktur' => $penerimaan->no_faktur,
                    'status_verifikasi' => $data['status_verifikasi'],
                    'stok_diperbarui' => $stokDiperbarui,
                ]),
                'alasan' => 'Verifikasi penerimaan faktur ' . $penerimaan->no_faktur . ' oleh Pemilik',
            ]);
        });

        return back()->with('success', 'Status verifikasi penerimaan berhasil diperbarui.');
    }

    public function lunasiPenerimaan(Request $request, Penerimaan $penerimaan)
    {
        $data = $request->validate([
            'catatan_pelunasan' => ['required', 'string', 'max:255'],
        ]);

        if (strtolower((string) $penerimaan->status_bayar) !== 'utang') {
            return back()->with('error', 'Hanya faktur berstatus utang yang dapat ditandai lunas.');
        }

        $catatan = trim($data['catatan_pelunasan']);

        DB::transaction(function () use ($penerimaan, $catatan) {
            $penerimaan->load('pemasok');

            $nilaiLama = [
                'status_bayar' => $penerimaan->status_bayar,
                'jatuh_tempo' => $penerimaan->jatuh_tempo,
            ];

            $updateData = [
                'status_bayar' => 'lunas',
            ];

            if (Schema::hasColumn($penerimaan->getTable(), 'catatan_pelunasan')) {
                $updateData['catatan_pelunasan'] = $catatan;
            }

            $penerimaan->update($updateData);

            JejakPerubahan::create([
                'waktu' => now(),
                'pengguna_id' => auth()->id(),
                'tabel' => 'penerimaan',
                'aksi' => 'pelunasan_utang',
                'nilai_lama' => json_encode($nilaiLama),
                'nilai_baru' => json_encode([
                    'no_faktur' => $penerimaan->no_faktur,
                    'pemasok' => $penerimaan->pemasok?->nama ?? '-',
                    'status_bayar' => 'lunas',
                    'catatan_pelunasan' => $catatan,
                ]),
                'alasan' => 'Pelunasan utang faktur ' . $penerimaan->no_faktur . ' (' . $catatan . ')',
            ]);
        });

        return back()->with('success', 'Faktur ' . $penerimaan->no_faktur . ' berhasil diubah menjadi LUNAS dengan catatan: ' . $catatan);
    }

    public function transaksi()
    {
        $transaksis = Transaksi::with(['kasir', 'details.barang'])
            ->orderByDesc('id')
            ->get();

        return view('pemilik.transaksi', compact('transaksis'));
    }

    public function updateStatusTransaksi(Request $request, Transaksi $transaksi)
    {
        $data = $request->validate([
            'status' => ['required', 'in:lunas,diduga_duplikat,batal'],
        ]);

        if ($transaksi->status === $data['status']) {
            return back()->with('error', 'Status transaksi sudah berada pada nilai tersebut.');
        }

        DB::transaction(function () use ($data, $transaksi) {
            $transaksi->load('details');
            $nilaiLama = ['status' => $transaksi->status];

            // Jika diubah menjadi batal dari status sebelumnya (bukan batal), kembalikan stok barang
            if ($data['status'] === 'batal' && $transaksi->status !== 'batal') {
                foreach ($transaksi->details as $detail) {
                    $barang = Barang::where('kode', $detail->kode_barang)->first();
                    if ($barang) {
                        $barang->increment('stok', (int) $detail->jumlah);
                    }
                }
            }

            $transaksi->update([
                'status' => $data['status'],
            ]);

            $noStruk = $transaksi->no_transaksi ?? $transaksi->no_struk ?? ('#' . $transaksi->id);

            JejakPerubahan::create([
                'waktu' => now(),
                'pengguna_id' => auth()->id(),
                'tabel' => 'transaksi',
                'aksi' => 'ubah_status_transaksi',
                'nilai_lama' => json_encode($nilaiLama),
                'nilai_baru' => json_encode([
                    'no_transaksi' => $noStruk,
                    'status' => $data['status'],
                ]),
                'alasan' => 'Pemilik memperbarui status transaksi ' . $noStruk,
            ]);
        });

        $noStruk = $transaksi->no_transaksi ?? $transaksi->no_struk ?? ('#' . $transaksi->id);

        return back()->with('success', 'Status transaksi ' . $noStruk . ' berhasil diperbarui.');
    }

    public function prosesRetur(Request $request, Retur $retur)
    {
        $data = $request->validate([
            'status' => ['required', 'in:disetujui,ditolak'],
        ]);

        if ($retur->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan retur ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($data, $retur) {
            $stokKembali = [];

            if ($data['status'] === 'disetujui' && (int) $retur->layak_jual === 1) {
                $barang = Barang::where('kode', $retur->kode_barang)->first();
                if ($barang && (int) $retur->jumlah > 0) {
                    $stokLama = $barang->stok;
                    $barang->increment('stok', (int) $retur->jumlah);
                    $stokKembali[$barang->kode] = [
                        'dari' => $stokLama,
                        'ke' => $stokLama + (int) $retur->jumlah,
                    ];
                }
            }

            $nilaiLama = [
                'status' => $retur->status,
                'disetujui_oleh' => $retur->disetujui_oleh,
            ];

            $retur->update([
                'status' => $data['status'],
                'disetujui_oleh' => auth()->id(),
            ]);

            JejakPerubahan::create([
                'waktu' => now(),
                'pengguna_id' => auth()->id(),
                'tabel' => 'retur',
                'aksi' => 'retur_' . $data['status'],
                'nilai_lama' => json_encode($nilaiLama),
                'nilai_baru' => json_encode([
                    'no_retur' => $retur->no_retur,
                    'kode_barang' => $retur->kode_barang,
                    'jumlah' => (int) $retur->jumlah,
                    'layak_jual' => (int) $retur->layak_jual,
                    'status' => $data['status'],
                    'disetujui_oleh' => auth()->id(),
                    'stok_kembali' => $stokKembali,
                ]),
                'alasan' => 'Persetujuan retur ' . $retur->no_retur . ' oleh Pemilik',
            ]);
        });

        return back()->with('success', 'Status persetujuan retur berhasil diperbarui.');
    }

    public function laporan(Request $request)
    {
        $dari = $request->get('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->get('sampai', now()->toDateString());

        $transaksis = Transaksi::with(['shift.kasir', 'details.barang'])
            ->whereBetween('waktu', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
            ->orderByDesc('waktu')
            ->get();

        $totalPenjualanValid = $transaksis->where('status', 'lunas')->sum('total');
        $totalDiskon = $transaksis->where('status', 'lunas')->sum('diskon');

        $totalReturDisetujui = 0;
        if (Schema::hasColumn('retur', 'total_retur')) {
            $queryRetur = Retur::where('status', 'disetujui');
            if (Schema::hasColumn('retur', 'created_at')) {
                $queryRetur->whereBetween('created_at', [$dari . ' 00:00:00', $sampai . ' 23:59:59']);
            }
            $totalReturDisetujui = $queryRetur->sum('total_retur');
        }

        $shifts = Shift::with('kasir')
            ->orderByDesc('id')
            ->get();

        return view('pemilik.laporan', compact(
            'dari',
            'sampai',
            'transaksis',
            'totalPenjualanValid',
            'totalDiskon',
            'totalReturDisetujui',
            'shifts'
        ));
    }

    public function jejak()
    {
        $jejak = JejakPerubahan::orderByDesc('waktu')
            ->orderByDesc('id')
            ->paginate(30);

        return view('pemilik.jejak', compact('jejak'));
    }
}