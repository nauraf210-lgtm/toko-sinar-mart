<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\JejakPerubahan;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('kode', 'like', "%{$cari}%")
                  ->orWhere('nama', 'like', "%{$cari}%")
                  ->orWhere('kategori', 'like', "%{$cari}%");
            });
        }

        if ($request->get('filter') === 'menipis') {
            $query->where('aktif', true)->whereColumn('stok', '<', 'stok_minimum');
        }

        $barangs = $query->orderBy('kode')->get();
        $jumlahMenipis = Barang::where('aktif', true)->whereColumn('stok', '<', 'stok_minimum')->count();

        return view('barang.index', compact('barangs', 'jumlahMenipis'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:30', 'unique:barang,kode'],
            'nama' => ['required', 'string', 'max:120'],
            'kategori' => ['nullable', 'string', 'max:60'],
            'satuan' => ['required', 'string', 'max:30'],
            'harga_beli' => ['required', 'integer', 'min:0'],
            'harga_jual' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
        ]);

        if ((int) $data['harga_jual'] < (int) $data['harga_beli']) {
            $pesan = 'Harga jual (Rp' . number_format((int) $data['harga_jual'], 0, ',', '.') . ') tidak boleh lebih rendah dari harga beli (Rp' . number_format((int) $data['harga_beli'], 0, ',', '.') . ') tanpa otorisasi khusus.';

            return back()
                ->withInput()
                ->with('error', $pesan);
        }

        $data['aktif'] = true;
        $barang = Barang::create($data);

        JejakPerubahan::create([
            'waktu' => now(),
            'pengguna_id' => auth()->id(),
            'tabel' => 'barang',
            'aksi' => 'tambah',
            'nilai_lama' => null,
            'nilai_baru' => json_encode($barang->only(['kode', 'nama', 'harga_beli', 'harga_jual', 'stok', 'stok_minimum'])),
            'alasan' => 'Pendaftaran barang baru',
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'kategori' => ['nullable', 'string', 'max:60'],
            'satuan' => ['required', 'string', 'max:30'],
            'harga_beli' => ['required', 'integer', 'min:0'],
            'harga_jual' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
        ]);

        if ((int) $data['harga_jual'] < (int) $data['harga_beli']) {
            $pesan = 'Harga jual (Rp' . number_format((int) $data['harga_jual'], 0, ',', '.') . ') tidak boleh lebih rendah dari harga beli (Rp' . number_format((int) $data['harga_beli'], 0, ',', '.') . ') tanpa otorisasi khusus.';

            return back()
                ->withInput()
                ->with('error', $pesan);
        }

        $nilaiLama = $barang->only(['nama', 'kategori', 'satuan', 'harga_beli', 'harga_jual', 'stok', 'stok_minimum']);
        $barang->update($data);

        JejakPerubahan::create([
            'waktu' => now(),
            'pengguna_id' => auth()->id(),
            'tabel' => 'barang',
            'aksi' => 'ubah',
            'nilai_lama' => json_encode($nilaiLama),
            'nilai_baru' => json_encode($barang->only(['nama', 'kategori', 'satuan', 'harga_beli', 'harga_jual', 'stok', 'stok_minimum'])),
            'alasan' => 'Perubahan data barang ' . $barang->kode,
        ]);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function nonaktifkan(Barang $barang)
    {
        $nilaiLama = ['aktif' => $barang->aktif];
        $barang->update(['aktif' => false]);

        JejakPerubahan::create([
            'waktu' => now(),
            'pengguna_id' => auth()->id(),
            'tabel' => 'barang',
            'aksi' => 'nonaktifkan',
            'nilai_lama' => json_encode($nilaiLama),
            'nilai_baru' => json_encode(['aktif' => false]),
            'alasan' => 'Barang dinonaktifkan (bukan dihapus)',
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang ' . $barang->kode . ' berhasil dinonaktifkan.');
    }
}