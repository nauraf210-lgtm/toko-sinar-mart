<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('username', 50)->unique();
            $table->string('password_hash');
            $table->enum('peran', ['pemilik', 'admin_gudang', 'kasir']);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('nama', 120);
            $table->string('kategori', 60)->nullable();
            $table->string('satuan', 30)->default('pcs');
            $table->bigInteger('harga_beli');
            $table->bigInteger('harga_jual');
            $table->integer('stok')->default(0);
            $table->integer('stok_minimum')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('pemasok', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 120);
            $table->string('kontak', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('shift', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kasir_id')->constrained('pengguna');
            $table->dateTime('waktu_buka');
            $table->dateTime('waktu_tutup')->nullable();
            $table->bigInteger('modal_awal')->default(0);
            $table->bigInteger('uang_fisik')->nullable();
            $table->bigInteger('selisih')->nullable();
            $table->boolean('terkunci')->default(false);
            $table->text('catatan_klarifikasi')->nullable();
            $table->timestamps();
        });

        Schema::create('penerimaan', function (Blueprint $table) {
            $table->id();
            $table->string('no_faktur', 50)->unique();
            $table->foreignId('pemasok_id')->constrained('pemasok');
            $table->date('tanggal');
            $table->enum('status_verifikasi', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->enum('status_bayar', ['tunai', 'utang'])->default('tunai');
            $table->date('jatuh_tempo')->nullable();
            $table->foreignId('dibuat_oleh')->constrained('pengguna');
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('pengguna');
            $table->timestamps();
        });

        Schema::create('detail_penerimaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penerimaan_id')->constrained('penerimaan')->cascadeOnDelete();
            $table->string('kode_barang', 30);
            $table->integer('jumlah_faktur');
            $table->integer('jumlah_baik');
            $table->integer('jumlah_rusak')->default(0);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('no_transaksi', 40)->unique();
            $table->string('kunci_idempoten', 100)->nullable();
            $table->foreignId('shift_id')->nullable()->constrained('shift');
            $table->dateTime('waktu');
            $table->bigInteger('subtotal');
            $table->bigInteger('diskon')->default(0);
            $table->bigInteger('total');
            $table->enum('metode_bayar', ['tunai', 'qris', 'transfer']);
            $table->bigInteger('nominal_bayar')->default(0);
            $table->bigInteger('kembalian')->default(0);
            $table->enum('status', ['lunas', 'diduga_duplikat', 'batal'])->default('lunas');
            $table->timestamps();
        });

        Schema::create('detail_transaksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained('transaksi')->cascadeOnDelete();
            $table->string('kode_barang', 30);
            $table->integer('jumlah');
            $table->bigInteger('harga_satuan');
            $table->bigInteger('harga_beli');
            $table->timestamps();
        });

        Schema::create('retur', function (Blueprint $table) {
            $table->id();
            $table->string('no_retur', 40)->unique();
            $table->foreignId('transaksi_id')->constrained('transaksi');
            $table->string('kode_barang', 30);
            $table->integer('jumlah');
            $table->text('alasan')->nullable();
            $table->enum('tindakan', ['pengembalian_uang', 'tukar_barang'])->default('pengembalian_uang');
            $table->boolean('layak_jual')->default(false);
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->foreignId('disetujui_oleh')->nullable()->constrained('pengguna');
            $table->timestamps();
        });

        Schema::create('jejak_perubahan', function (Blueprint $table) {
            $table->id();
            $table->dateTime('waktu');
            $table->foreignId('pengguna_id')->nullable()->constrained('pengguna');
            $table->string('tabel', 50);
            $table->string('aksi', 50);
            $table->text('nilai_lama')->nullable();
            $table->text('nilai_baru')->nullable();
            $table->text('alasan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jejak_perubahan');
        Schema::dropIfExists('retur');
        Schema::dropIfExists('detail_transaksi');
        Schema::dropIfExists('transaksi');
        Schema::dropIfExists('detail_penerimaan');
        Schema::dropIfExists('penerimaan');
        Schema::dropIfExists('shift');
        Schema::dropIfExists('pemasok');
        Schema::dropIfExists('barang');
        Schema::dropIfExists('pengguna');
    }
};