<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailPenerimaan;
use App\Models\JejakPerubahan;
use App\Models\Pemasok;
use App\Models\Penerimaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerimaanController extends Controller
{
    public function index()
    {
        $penerimaans = Penerimaan::with(['pemasok', 'details.barang', 'pembuat'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        return view('penerimaan.index', compact('penerimaans'));
    }

    public function create()
    {
        $pemasoks = Pemasok::orderBy('nama')->get();
        $barangs = Barang::where('aktif', true)->orderBy('kode')->get();

        return view('penerimaan.create', compact('pemasoks', 'barangs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'no_faktur' => ['required', 'string', 'max:50', 'unique:penerimaan,no_faktur'],
            'pemasok_id' => ['required', 'exists:pemasok,id'],
            'tanggal' => ['required', 'date'],
            'status_bayar' => ['required', 'in:tunai,utang'],
            'jatuh_tempo' => ['nullable', 'date', 'required_if:status_bayar,utang'],
            'kode_barang' => ['required', 'array', 'min:1'],
            'kode_barang.*' => ['required', 'string', 'exists:barang,kode'],
            'jumlah_faktur' => ['required', 'array', 'min:1'],
            'jumlah_faktur.*' => ['required', 'integer', 'min:1'],
            'jumlah_baik' => ['required', 'array', 'min:1'],
            'jumlah_baik.*' => ['required', 'integer', 'min:0'],
            'jumlah_rusak' => ['required', 'array', 'min:1'],
            'jumlah_rusak.*' => ['required', 'integer', 'min:0'],
            'catatan' => ['nullable', 'array'],
            'catatan.*' => ['nullable', 'string'],
        ]);

        foreach ($data['kode_barang'] as $i => $kode) {
            $faktur = (int) $data['jumlah_faktur'][$i];
            $baik = (int) $data['jumlah_baik'][$i];
            $rusak = (int) $data['jumlah_rusak'][$i];

            if (($baik + $rusak) > $faktur) {
                return back()->withInput()->with(
                    'error',
                    "Pada barang {$kode}, jumlah baik ({$baik}) + rusak ({$rusak}) tidak boleh melebihi jumlah faktur ({$faktur})."
                );
            }
        }

        DB::transaction(function () use ($data) {
            $penerimaan = Penerimaan::create([
                'no_faktur' => $data['no_faktur'],
                'pemasok_id' => $data['pemasok_id'],
                'tanggal' => $data['tanggal'],
                'status_verifikasi' => 'menunggu',
                'status_bayar' => $data['status_bayar'],
                'jatuh_tempo' => $data['status_bayar'] === 'utang' ? $data['jatuh_tempo'] : null,
                'dibuat_oleh' => auth()->id(),
                'diverifikasi_oleh' => null,
            ]);

            $itemRingkas = [];
            foreach ($data['kode_barang'] as $i => $kode) {
                $detail = DetailPenerimaan::create([
                    'penerimaan_id' => $penerimaan->id,
                    'kode_barang' => $kode,
                    'jumlah_faktur' => (int) $data['jumlah_faktur'][$i],
                    'jumlah_baik' => (int) $data['jumlah_baik'][$i],
                    'jumlah_rusak' => (int) $data['jumlah_rusak'][$i],
                    'catatan' => $data['catatan'][$i] ?? null,
                ]);
                $itemRingkas[] = $detail->only(['kode_barang', 'jumlah_faktur', 'jumlah_baik', 'jumlah_rusak']);
            }

            JejakPerubahan::create([
                'waktu' => now(),
                'pengguna_id' => auth()->id(),
                'tabel' => 'penerimaan',
                'aksi' => 'input_faktur',
                'nilai_lama' => null,
                'nilai_baru' => json_encode([
                    'no_faktur' => $penerimaan->no_faktur,
                    'status_verifikasi' => 'menunggu',
                    'items' => $itemRingkas,
                ]),
                'alasan' => 'Pencatatan penerimaan barang oleh Admin Gudang',
            ]);
        });

        return redirect()->route('penerimaan.index')
            ->with('success', 'Faktur penerimaan berhasil dicatat dan menunggu verifikasi Pemilik.');
    }
}