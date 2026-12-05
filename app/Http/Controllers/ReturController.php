<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\JejakPerubahan;
use App\Models\Retur;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturController extends Controller
{
    public function index()
    {
        $returs = Retur::with(['transaksi'])
            ->orderByDesc('id')
            ->get();

        $barangs = Barang::orderBy('kode')->get()->keyBy('kode');

        $transaksis = Transaksi::with(['details.barang'])
            ->where('status', '!=', 'dibatalkan')
            ->orderByDesc('id')
            ->get();

        return view('retur.index', compact('returs', 'barangs', 'transaksis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'no_retur' => ['required', 'string', 'max:50', 'unique:retur,no_retur'],
            'transaksi_id' => ['required', 'exists:transaksi,id'],
            'kode_barang' => ['required', 'string', 'exists:barang,kode'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'kondisi' => ['required', 'in:baik,rusak'],
            'alasan' => ['required', 'string', 'max:500'],
            'tindakan' => ['nullable', 'string', 'max:100'],
        ]);

        $detailTrx = DetailTransaksi::where('transaksi_id', $data['transaksi_id'])
            ->where('kode_barang', $data['kode_barang'])
            ->first();

        if (!$detailTrx) {
            return back()->withInput()->with('error', 'Barang tersebut tidak terdapat pada struk transaksi yang dipilih.');
        }

        $qtyRetur = (int) $data['jumlah'];
        if ($qtyRetur > (int) $detailTrx->jumlah) {
            return back()->withInput()->with(
                'error',
                "Jumlah retur ({$qtyRetur}) melebihi jumlah beli pada struk ({$detailTrx->jumlah})."
            );
        }

        $layakJual = $data['kondisi'] === 'baik' ? 1 : 0;
        $tindakan = $data['tindakan'] ?? ($data['kondisi'] === 'baik' ? 'tukar_barang' : 'pengembalian_uang');

        DB::transaction(function () use ($data, $qtyRetur, $layakJual, $tindakan) {
            $retur = Retur::create([
                'no_retur' => $data['no_retur'],
                'transaksi_id' => $data['transaksi_id'],
                'kode_barang' => $data['kode_barang'],
                'jumlah' => $qtyRetur,
                'alasan' => $data['alasan'],
                'tindakan' => $tindakan,
                'layak_jual' => $layakJual,
                'status' => 'menunggu',
                'disetujui_oleh' => null,
            ]);

            JejakPerubahan::create([
                'waktu' => now(),
                'pengguna_id' => auth()->id(),
                'tabel' => 'retur',
                'aksi' => 'ajukan_retur',
                'nilai_lama' => null,
                'nilai_baru' => json_encode([
                    'no_retur' => $retur->no_retur,
                    'kode_barang' => $retur->kode_barang,
                    'jumlah' => $retur->jumlah,
                    'layak_jual' => $retur->layak_jual,
                    'tindakan' => $retur->tindakan,
                    'status' => $retur->status,
                ]),
                'alasan' => $data['alasan'],
            ]);
        });

        return back()->with('success', 'Pengajuan retur berhasil dikirim dan menunggu persetujuan Pemilik.');
    }
}