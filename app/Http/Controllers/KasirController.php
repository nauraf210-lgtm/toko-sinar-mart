<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\JejakPerubahan;
use App\Models\Shift;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function index()
    {
        $kasirId = auth()->id();

        $shiftAktif = Shift::where('kasir_id', $kasirId)
            ->whereNull('waktu_tutup')
            ->where('terkunci', false)
            ->latest('id')
            ->first();

        $riwayatShift = Shift::where('kasir_id', $kasirId)
            ->orderByDesc('id')
            ->get();

        $shiftIds = $riwayatShift->pluck('id');

        $barangs = Barang::where('aktif', true)
            ->where('stok', '>', 0)
            ->orderBy('kategori')
            ->orderBy('kode')
            ->get();

        $transaksis = Transaksi::with(['details.barang'])
            ->whereIn('shift_id', $shiftIds)
            ->orderByDesc('id')
            ->take(20)
            ->get();

        $kasSistem = 0;
        if ($shiftAktif) {
            $totalTunai = Transaksi::where('shift_id', $shiftAktif->id)
                ->where('metode_bayar', 'tunai')
                ->where('status', '!=', 'batal')
                ->sum('total');
            $kasSistem = (int) $shiftAktif->modal_awal + (int) $totalTunai;
        }

        return view('kasir.index', compact(
            'shiftAktif',
            'riwayatShift',
            'barangs',
            'transaksis',
            'kasSistem'
        ));
    }

    public function bukaShift(Request $request)
    {
        $data = $request->validate([
            'modal_awal' => ['required', 'integer', 'min:0'],
        ]);

        $sudahAda = Shift::where('kasir_id', auth()->id())
            ->whereNull('waktu_tutup')
            ->where('terkunci', false)
            ->exists();

        if ($sudahAda) {
            return back()->with('error', 'Masih ada shift yang terbuka. Tutup shift terlebih dahulu.');
        }

        $shift = Shift::create([
            'kasir_id' => auth()->id(),
            'waktu_buka' => now(),
            'waktu_tutup' => null,
            'modal_awal' => (int) $data['modal_awal'],
            'terkunci' => false,
        ]);

        JejakPerubahan::create([
            'waktu' => now(),
            'pengguna_id' => auth()->id(),
            'tabel' => 'shift',
            'aksi' => 'buka_shift',
            'nilai_lama' => null,
            'nilai_baru' => json_encode($shift->only(['id', 'modal_awal', 'waktu_buka', 'terkunci'])),
            'alasan' => 'Kasir membuka shift baru',
        ]);

        return back()->with('success', 'Shift berhasil dibuka.');
    }

    public function tutupShift(Request $request, Shift $shift)
    {
        if ($shift->kasir_id !== auth()->id() || !is_null($shift->waktu_tutup) || $shift->terkunci) {
            return back()->with('error', 'Shift tidak valid atau sudah ditutup.');
        }

        $data = $request->validate([
            'uang_fisik_akhir' => ['required', 'integer', 'min:0'],
            'catatan_klarifikasi' => ['nullable', 'string', 'max:500'],
        ]);

        $totalTunai = Transaksi::where('shift_id', $shift->id)
            ->where('metode_bayar', 'tunai')
            ->where('status', '!=', 'batal')
            ->sum('total');

        $kasSeharusnya = (int) $shift->modal_awal + (int) $totalTunai;
        $uangFisik = (int) $data['uang_fisik_akhir'];
        $selisih = $uangFisik - $kasSeharusnya;

        if ($selisih !== 0 && empty(trim((string) ($data['catatan_klarifikasi'] ?? '')))) {
            return back()->withInput()->with(
                'error',
                'Terdapat selisih kas sebesar Rp' . number_format($selisih, 0, ',', '.') . '. Wajib mengisi catatan klarifikasi.'
            );
        }

        $nilaiLama = $shift->only(['waktu_tutup', 'uang_fisik', 'selisih', 'terkunci']);

        $shift->update([
            'waktu_tutup' => now(),
            'uang_fisik' => $uangFisik,
            'selisih' => $selisih,
            'terkunci' => true,
            'catatan_klarifikasi' => $data['catatan_klarifikasi'] ?? null,
        ]);

        JejakPerubahan::create([
            'waktu' => now(),
            'pengguna_id' => auth()->id(),
            'tabel' => 'shift',
            'aksi' => 'tutup_shift',
            'nilai_lama' => json_encode($nilaiLama),
            'nilai_baru' => json_encode($shift->only(['waktu_tutup', 'uang_fisik', 'selisih', 'terkunci'])),
            'alasan' => 'Kasir menutup dan mengunci shift',
        ]);

        return back()->with('success', 'Shift berhasil ditutup dan dikunci.');
    }

    public function simpanTransaksi(Request $request)
    {
        $shiftAktif = Shift::where('kasir_id', auth()->id())
            ->whereNull('waktu_tutup')
            ->where('terkunci', false)
            ->latest('id')
            ->first();

        if (!$shiftAktif) {
            return $this->respondError($request, 'Buka shift terlebih dahulu sebelum mencatat transaksi.');
        }

        // Normalisasi jika payload lama memakai kode_barang & jumlah satuan
        $rawItems = $request->input('items');
        if (!is_array($rawItems) && $request->filled('kode_barang')) {
            $rawItems = [[
                'kode_barang' => $request->input('kode_barang'),
                'jumlah' => $request->input('jumlah', 1),
            ]];
            $request->merge(['items' => $rawItems]);
        }

        $metodeInput = strtolower((string) $request->input('metode_bayar', 'tunai'));
        if ($metodeInput === 'debit') {
            $metodeInput = 'transfer';
        }
        if ($metodeInput === 'transfer') {
            $request->merge(['metode_bayar' => 'transfer']);
        }

        $data = $request->validate([
            'no_struk' => ['nullable', 'string', 'max:50', 'unique:transaksi,no_transaksi'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.kode_barang' => ['required', 'string', 'exists:barang,kode'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'metode_bayar' => ['required', 'in:tunai,qris,transfer'],
            'nominal_bayar' => ['nullable', 'integer', 'min:0'],
        ]);

        // Gabungkan jumlah per kode_barang jika ada kode yang sama
        $mergedQty = [];
        foreach ($data['items'] as $row) {
            $kode = $row['kode_barang'];
            $mergedQty[$kode] = ($mergedQty[$kode] ?? 0) + (int) $row['jumlah'];
        }

        $subtotal = 0;
        $detailItems = [];

        foreach ($mergedQty as $kode => $qty) {
            $barang = Barang::where('kode', $kode)->where('aktif', true)->first();
            if (!$barang) {
                return $this->respondError($request, "Barang {$kode} tidak ditemukan atau tidak aktif.");
            }
            if ((int) $barang->stok < $qty) {
                return $this->respondError($request, "Stok {$barang->nama} tidak mencukupi (tersedia: {$barang->stok}).");
            }

            $hargaJual = (int) $barang->harga_jual;
            $lineSubtotal = $hargaJual * $qty;
            $subtotal += $lineSubtotal;

            $detailItems[] = [
                'barang' => $barang,
                'kode_barang' => $barang->kode,
                'nama_barang' => $barang->nama,
                'jumlah' => $qty,
                'harga_satuan' => $hargaJual,
                'harga_beli' => (int) ($barang->harga_beli ?? 0),
                'subtotal' => $lineSubtotal,
            ];
        }

        $diskon = $subtotal > 100000 ? (int) round($subtotal * 0.05) : 0;
        $total = max(0, $subtotal - $diskon);

        $metodeBayar = $data['metode_bayar'];
        $nominalBayar = $metodeBayar === 'tunai'
            ? (int) ($data['nominal_bayar'] ?? 0)
            : $total;

        if ($metodeBayar === 'tunai' && $nominalBayar < $total) {
            return $this->respondError($request, 'Nominal uang tunai kurang dari total pembayaran.');
        }

        $kembalian = $metodeBayar === 'tunai' ? max(0, $nominalBayar - $total) : 0;

        $noStruk = !empty($data['no_struk'])
            ? (string) $data['no_struk']
            : 'TRX-' . now()->format('Ymd') . '-' . str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);

        $waktuTransaksi = now();
        $shiftKasirIds = Shift::where('kasir_id', auth()->id())->pluck('id');

        $kandidatMirip = Transaksi::with('details')
            ->whereIn('shift_id', $shiftKasirIds)
            ->where('total', $total)
            ->where('waktu', '>=', $waktuTransaksi->copy()->subMinute())
            ->orderByDesc('id')
            ->get();

        $signatureBaru = collect($detailItems)
            ->map(fn($it) => $it['kode_barang'] . ':' . $it['jumlah'])
            ->sort()
            ->implode('|');

        $transaksiMirip = $kandidatMirip->first(function ($trx) use ($signatureBaru) {
            $sigLama = $trx->details
                ->map(fn($d) => $d->kode_barang . ':' . ($d->jumlah ?? $d->qty ?? 0))
                ->sort()
                ->implode('|');

            return $sigLama === $signatureBaru;
        });

        $statusTransaksi = $transaksiMirip ? 'diduga_duplikat' : 'lunas';
        $catatanDuplikat = $transaksiMirip
            ? 'Terdeteksi mirip dengan struk ' . $transaksiMirip->no_transaksi . ' dalam 1 menit terakhir.'
            : null;

        $transaksi = DB::transaction(function () use (
            $noStruk,
            $shiftAktif,
            $waktuTransaksi,
            $detailItems,
            $subtotal,
            $diskon,
            $total,
            $metodeBayar,
            $nominalBayar,
            $kembalian,
            $statusTransaksi,
            $catatanDuplikat
        ) {
            $trx = new Transaksi();
            $trx->no_transaksi = $noStruk;
            $trx->kunci_idempoten = 'IDEMP-' . $noStruk . '-' . $waktuTransaksi->timestamp;
            $trx->shift_id = $shiftAktif->id;
            $trx->waktu = $waktuTransaksi;
            $trx->subtotal = $subtotal;
            $trx->diskon = $diskon;
            $trx->total = $total;
            $trx->metode_bayar = $metodeBayar;
            $trx->nominal_bayar = $nominalBayar;
            $trx->kembalian = $kembalian;
            $trx->status = $statusTransaksi;
            if ($catatanDuplikat !== null) {
                $trx->catatan_duplikat = $catatanDuplikat;
            }
            $trx->save();

            $stokLog = [];
            foreach ($detailItems as $item) {
                DetailTransaksi::create([
                    'transaksi_id' => $trx->id,
                    'kode_barang' => $item['kode_barang'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'harga_beli' => $item['harga_beli'],
                ]);

                $stokLama = (int) $item['barang']->stok;
                $item['barang']->decrement('stok', $item['jumlah']);
                $stokLog['stok_' . $item['kode_barang']] = $stokLama - $item['jumlah'];
            }

            JejakPerubahan::create([
                'waktu' => $waktuTransaksi,
                'pengguna_id' => auth()->id(),
                'tabel' => 'transaksi',
                'aksi' => 'tambah_transaksi',
                'nilai_lama' => null,
                'nilai_baru' => json_encode(array_merge([
                    'no_transaksi' => $trx->no_transaksi,
                    'total' => $total,
                    'status' => $statusTransaksi,
                ], $stokLog)),
                'alasan' => $catatanDuplikat ?? 'Pencatatan transaksi kasir',
            ]);

            return $trx;
        });

        $strukData = [
            'no_transaksi' => $transaksi->no_transaksi,
            'tanggal' => $waktuTransaksi->format('d/m/Y H:i'),
            'kasir' => auth()->user()->nama ?? auth()->user()->name ?? auth()->user()->username ?? 'Kasir',
            'items' => collect($detailItems)->map(fn($it) => [
                'nama' => $it['nama_barang'],
                'qty' => $it['jumlah'],
                'harga' => $it['harga_satuan'],
                'subtotal' => $it['subtotal'],
            ])->values(),
            'subtotal' => $subtotal,
            'diskon' => $diskon,
            'total' => $total,
            'metode_bayar' => $metodeBayar === 'transfer' ? 'TRANSFER / DEBIT' : strtoupper($metodeBayar),
            'nominal_bayar' => $nominalBayar,
            'kembalian' => $kembalian,
            'status' => $statusTransaksi,
            'catatan_duplikat' => $catatanDuplikat,
        ];

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $statusTransaksi === 'diduga_duplikat'
                    ? 'Transaksi tersimpan dengan status DIDUGA DUPLIKAT untuk ditinjau Pemilik.'
                    : 'Transaksi berhasil disimpan dan stok barang telah diperbarui.',
                'struk' => $strukData,
            ]);
        }

        $pesan = $statusTransaksi === 'diduga_duplikat'
            ? 'Transaksi tersimpan dengan status DIDUGA DUPLIKAT untuk ditinjau Pemilik.'
            : 'Transaksi berhasil disimpan dan stok barang telah diperbarui.';

        return back()
            ->with($statusTransaksi === 'diduga_duplikat' ? 'error' : 'success', $pesan)
            ->with('struk_terakhir', $strukData);
    }

    private function respondError(Request $request, string $message)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], 422);
        }

        return back()->withInput()->with('error', $message);
    }
}