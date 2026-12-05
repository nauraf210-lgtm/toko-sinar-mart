<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SinarMartSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // 1. Pengguna (Pemilik, Admin Gudang, Kasir Rina)
        DB::table('pengguna')->insertOrIgnore([
            [
                'id' => 1,
                'nama' => 'Budi Santoso (Pemilik)',
                'username' => 'pemilik',
                'password_hash' => Hash::make('pemilik123'),
                'peran' => 'pemilik',
                'aktif' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'nama' => 'Sari Wulandari (Admin Gudang)',
                'username' => 'admingudang',
                'password_hash' => Hash::make('gudang123'),
                'peran' => 'admin_gudang',
                'aktif' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'nama' => 'Rina',
                'username' => 'rina',
                'password_hash' => Hash::make('kasir123'),
                'peran' => 'kasir',
                'aktif' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 2. Data Barang Uji (B001 - B005)
        DB::table('barang')->insertOrIgnore([
            ['kode' => 'B001', 'nama' => 'Beras 5 kg', 'kategori' => 'Sembako', 'satuan' => 'karung', 'harga_beli' => 62000, 'harga_jual' => 68000, 'stok' => 40, 'stok_minimum' => 10, 'aktif' => true, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'B002', 'nama' => 'Minyak 1 L', 'kategori' => 'Sembako', 'satuan' => 'pcs', 'harga_beli' => 16000, 'harga_jual' => 18000, 'stok' => 60, 'stok_minimum' => 15, 'aktif' => true, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'B003', 'nama' => 'Teh Botol', 'kategori' => 'Minuman', 'satuan' => 'botol', 'harga_beli' => 3800, 'harga_jual' => 5000, 'stok' => 120, 'stok_minimum' => 24, 'aktif' => true, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'B004', 'nama' => 'Air Mineral 600 ml', 'kategori' => 'Minuman', 'satuan' => 'botol', 'harga_beli' => 2000, 'harga_jual' => 3000, 'stok' => 10, 'stok_minimum' => 24, 'aktif' => true, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'B005', 'nama' => 'Gula 1 kg', 'kategori' => 'Sembako', 'satuan' => 'kg', 'harga_beli' => 14000, 'harga_jual' => 16000, 'stok' => 8, 'stok_minimum' => 12, 'aktif' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 3. Pemasok
        DB::table('pemasok')->insertOrIgnore([
            ['id' => 1, 'nama' => 'PT Sumber Tirta Makmur', 'kontak' => '0812-3456-7801', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'nama' => 'CV Mitra Sembako Jaya', 'kontak' => '0812-3456-7802', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 4. Shift Rina (modal Rp200.000, uang fisik Rp308.050, sudah ditutup, catatan "ambil Rp5.000")
        DB::table('shift')->insertOrIgnore([
            [
                'id' => 1,
                'kasir_id' => 3,
                'waktu_buka' => '2026-12-05 07:00:00',
                'waktu_tutup' => '2026-12-05 14:00:00',
                'modal_awal' => 200000,
                'uang_fisik' => 308050,
                'selisih' => 108050,
                'terkunci' => true,
                'catatan_klarifikasi' => 'Terdapat catatan "ambil Rp5.000" tanpa waktu, tujuan, atau persetujuan pemilik.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 5. Transaksi TRX-20261205-0007 & TRX-20261205-0008
        DB::table('transaksi')->insertOrIgnore([
            [
                'id' => 1,
                'no_transaksi' => 'TRX-20261205-0007',
                'kunci_idempoten' => 'IDEMP-TRX-0007',
                'shift_id' => 1,
                'waktu' => '2026-12-05 09:41:00',
                'subtotal' => 119000,
                'diskon' => 5950,
                'total' => 113050,
                'metode_bayar' => 'tunai',
                'nominal_bayar' => 120000,
                'kembalian' => 6950,
                'status' => 'lunas',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'no_transaksi' => 'TRX-20261205-0008',
                'kunci_idempoten' => null,
                'shift_id' => 1,
                'waktu' => '2026-12-05 09:42:00',
                'subtotal' => 119000,
                'diskon' => 5950,
                'total' => 113050,
                'metode_bayar' => 'tunai',
                'nominal_bayar' => 120000,
                'kembalian' => 6950,
                'status' => 'lunas',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('detail_transaksi')->insertOrIgnore([
            ['transaksi_id' => 1, 'kode_barang' => 'B001', 'jumlah' => 1, 'harga_satuan' => 68000, 'harga_beli' => 62000, 'created_at' => $now, 'updated_at' => $now],
            ['transaksi_id' => 1, 'kode_barang' => 'B002', 'jumlah' => 2, 'harga_satuan' => 18000, 'harga_beli' => 16000, 'created_at' => $now, 'updated_at' => $now],
            ['transaksi_id' => 1, 'kode_barang' => 'B003', 'jumlah' => 3, 'harga_satuan' => 5000, 'harga_beli' => 3800, 'created_at' => $now, 'updated_at' => $now],
            ['transaksi_id' => 2, 'kode_barang' => 'B001', 'jumlah' => 1, 'harga_satuan' => 68000, 'harga_beli' => 62000, 'created_at' => $now, 'updated_at' => $now],
            ['transaksi_id' => 2, 'kode_barang' => 'B002', 'jumlah' => 2, 'harga_satuan' => 18000, 'harga_beli' => 16000, 'created_at' => $now, 'updated_at' => $now],
            ['transaksi_id' => 2, 'kode_barang' => 'B003', 'jumlah' => 3, 'harga_satuan' => 5000, 'harga_beli' => 3800, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 6. Penerimaan faktur 24 botol Air Mineral (B004) menunggu verifikasi (22 baik, 2 rusak)
        DB::table('penerimaan')->insertOrIgnore([
            [
                'id' => 1,
                'no_faktur' => 'FKT-20261205-001',
                'pemasok_id' => 1,
                'tanggal' => '2026-12-05',
                'status_verifikasi' => 'menunggu',
                'status_bayar' => 'tunai',
                'jatuh_tempo' => null,
                'dibuat_oleh' => 2,
                'diverifikasi_oleh' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('detail_penerimaan')->insertOrIgnore([
            [
                'penerimaan_id' => 1,
                'kode_barang' => 'B004',
                'jumlah_faktur' => 24,
                'jumlah_baik' => 22,
                'jumlah_rusak' => 2,
                'catatan' => '2 botol penyok saat pengiriman; menunggu keputusan pemilik.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 7. Retur 1 Teh Botol (B003) dari TRX-0007 menunggu persetujuan
        DB::table('retur')->insertOrIgnore([
            [
                'id' => 1,
                'no_retur' => 'RTR-20261206-0001',
                'transaksi_id' => 1,
                'kode_barang' => 'B003',
                'jumlah' => 1,
                'alasan' => 'Kemasan teh botol bocor, dibawa bersama struk sah keesokan harinya.',
                'tindakan' => 'pengembalian_uang',
                'layak_jual' => false,
                'status' => 'menunggu',
                'disetujui_oleh' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
