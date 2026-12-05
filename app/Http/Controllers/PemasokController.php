<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PemasokController extends Controller
{
    private function getPemasokId()
    {
        return Auth::user()->pemasok_id ?? null;
    }

    private function getPemasokInfo($pemasokId)
    {
        if (!$pemasokId) {
            return null;
        }

        return DB::table('pemasok')->where('id', $pemasokId)->first();
    }

    private function tolakAkses()
    {
        return redirect()
            ->route('pemasok.dashboard')
            ->with('error', 'Akses Ditolak: Anda tidak memiliki wewenang untuk membuka modul ini');
    }

    public function dashboard()
    {
        $pemasokId = $this->getPemasokId();
        if (!$pemasokId) {
            return $this->tolakAkses();
        }

        $pemasok = $this->getPemasokInfo($pemasokId);

        $totalFaktur = DB::table('penerimaan')
            ->where('pemasok_id', $pemasokId)
            ->count();

        $menungguVerifikasi = DB::table('penerimaan')
            ->where('pemasok_id', $pemasokId)
            ->where('status_verifikasi', 'menunggu')
            ->count();

        $statusUtang = DB::table('penerimaan')
            ->where('pemasok_id', $pemasokId)
            ->where('status_bayar', 'utang')
            ->count();

        $statusLunas = DB::table('penerimaan')
            ->where('pemasok_id', $pemasokId)
            ->whereIn('status_bayar', ['lunas', 'tunai'])
            ->count();

        $pesananRestokTerbaru = DB::table('penerimaan as p')
            ->leftJoin('detail_penerimaan as dp', 'p.id', '=', 'dp.penerimaan_id')
            ->select(
                'p.id',
                'p.no_faktur',
                'p.tanggal',
                'p.status_verifikasi',
                'p.status_bayar',
                'p.jatuh_tempo',
                DB::raw('COALESCE(SUM(dp.jumlah_faktur), 0) as total_faktur_qty'),
                DB::raw('COALESCE(SUM(dp.jumlah_baik), 0) as total_baik'),
                DB::raw('COALESCE(SUM(dp.jumlah_rusak), 0) as total_rusak')
            )
            ->where('p.pemasok_id', $pemasokId)
            ->groupBy('p.id', 'p.no_faktur', 'p.tanggal', 'p.status_verifikasi', 'p.status_bayar', 'p.jatuh_tempo')
            ->orderByDesc('p.tanggal')
            ->orderByDesc('p.id')
            ->take(5)
            ->get();

        return view('pemasok.dashboard', compact(
            'pemasok',
            'totalFaktur',
            'menungguVerifikasi',
            'statusUtang',
            'statusLunas',
            'pesananRestokTerbaru'
        ));
    }

    public function penerimaan()
    {
        $pemasokId = $this->getPemasokId();
        if (!$pemasokId) {
            return $this->tolakAkses();
        }

        $pemasok = $this->getPemasokInfo($pemasokId);

        $penerimaans = DB::table('penerimaan as p')
            ->leftJoin('pemasok as pm', 'p.pemasok_id', '=', 'pm.id')
            ->select(
                'p.*',
                'pm.nama as nama_pemasok'
            )
            ->where('p.pemasok_id', $pemasokId)
            ->orderByDesc('p.tanggal')
            ->orderByDesc('p.id')
            ->get();

        $penerimaanIds = $penerimaans->pluck('id');

        $rekapDetail = $penerimaanIds->isNotEmpty()
            ? DB::table('detail_penerimaan')
                ->select(
                    'penerimaan_id',
                    DB::raw('COALESCE(SUM(jumlah_faktur), 0) as total_faktur_qty'),
                    DB::raw('COALESCE(SUM(jumlah_baik), 0) as total_baik'),
                    DB::raw('COALESCE(SUM(jumlah_rusak), 0) as total_rusak')
                )
                ->whereIn('penerimaan_id', $penerimaanIds)
                ->groupBy('penerimaan_id')
                ->get()
                ->keyBy('penerimaan_id')
            : collect();

        foreach ($penerimaans as $row) {
            $rekap = $rekapDetail->get($row->id);
            $row->total_faktur_qty = (int) ($rekap->total_faktur_qty ?? 0);
            $row->total_baik = (int) ($rekap->total_baik ?? 0);
            $row->total_rusak = (int) ($rekap->total_rusak ?? 0);
        }

        return view('pemasok.penerimaan', compact('pemasok', 'penerimaans'));
    }

    public function detailPenerimaan($penerimaan)
    {
        $pemasokId = $this->getPemasokId();
        if (!$pemasokId) {
            return $this->tolakAkses();
        }

        $pemasok = $this->getPemasokInfo($pemasokId);

        $dataPenerimaan = DB::table('penerimaan as p')
            ->leftJoin('pemasok as pm', 'p.pemasok_id', '=', 'pm.id')
            ->select(
                'p.*',
                'pm.nama as nama_pemasok',
                'pm.kontak as kontak_pemasok'
            )
            ->where('p.id', $penerimaan)
            ->first();

        if (!$dataPenerimaan) {
            abort(404);
        }

        // Validasi pembatasan data antar pemasok
        if ((int) $dataPenerimaan->pemasok_id !== (int) $pemasokId) {
            return $this->tolakAkses();
        }

        $details = DB::table('detail_penerimaan as dp')
            ->leftJoin('barang as b', 'dp.kode_barang', '=', 'b.kode')
            ->select(
                'dp.*',
                'b.kode as kode_barang_master',
                'b.nama as nama_barang',
                'b.satuan',
                'b.harga_beli as harga_satuan'
            )
            ->where('dp.penerimaan_id', $dataPenerimaan->id)
            ->get();

        return view('pemasok.detail_penerimaan', [
            'pemasok' => $pemasok,
            'penerimaan' => $dataPenerimaan,
            'details' => $details,
        ]);
    }

    public function pembayaran()
    {
        $pemasokId = $this->getPemasokId();
        if (!$pemasokId) {
            return $this->tolakAkses();
        }

        $pemasok = $this->getPemasokInfo($pemasokId);

        $pembayarans = DB::table('penerimaan as p')
            ->leftJoin('pemasok as pm', 'p.pemasok_id', '=', 'pm.id')
            ->select(
                'p.id',
                'p.no_faktur',
                'p.pemasok_id',
                'p.tanggal',
                'p.status_verifikasi',
                'p.status_bayar',
                'p.jatuh_tempo',
                'pm.nama as nama_pemasok'
            )
            ->where('p.pemasok_id', $pemasokId)
            ->orderByDesc('p.tanggal')
            ->orderByDesc('p.id')
            ->get();

        return view('pemasok.pembayaran', compact('pemasok', 'pembayarans'));
    }
}