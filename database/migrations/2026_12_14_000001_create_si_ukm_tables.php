<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user', function (Blueprint $table) {
            $table->increments('id_user');
            $table->string('username', 50)->unique();
            $table->string('email', 100)->unique();
            $table->string('password', 255);
            $table->enum('role', ['admin', 'dosen', 'mahasiswa']);
        });

        Schema::create('admin', function (Blueprint $table) {
            $table->increments('id_admin');
            $table->unsignedInteger('id_user')->unique();
            $table->string('nama', 100);
            $table->string('no_telp', 20);

            $table->foreign('id_user')->references('id_user')->on('user')->cascadeOnDelete()->cascadeOnUpdate();
        });

        Schema::create('dosen', function (Blueprint $table) {
            $table->increments('id_dosen');
            $table->unsignedInteger('id_user')->unique();
            $table->string('nip', 30)->unique();
            $table->string('nama', 100);
            $table->string('no_telp', 20);

            $table->foreign('id_user')->references('id_user')->on('user')->cascadeOnDelete()->cascadeOnUpdate();
        });

        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->increments('id_mahasiswa');
            $table->unsignedInteger('id_user')->unique();
            $table->string('nim', 7)->unique();
            $table->string('nama', 100);
            $table->string('prodi', 100);
            $table->string('no_telp', 20);

            $table->foreign('id_user')->references('id_user')->on('user')->cascadeOnDelete()->cascadeOnUpdate();
        });

        Schema::create('ukm', function (Blueprint $table) {
            $table->increments('id_ukm');
            $table->unsignedInteger('id_dosen');
            $table->string('nama_ukm', 100)->unique();
            $table->string('kategori', 50);
            $table->text('deskripsi');

            $table->foreign('id_dosen')->references('id_dosen')->on('dosen')->restrictOnDelete()->cascadeOnUpdate();
        });

        Schema::create('keanggotaan', function (Blueprint $table) {
            $table->increments('id_keanggotaan');
            $table->unsignedInteger('id_mahasiswa');
            $table->unsignedInteger('id_ukm');
            $table->string('jabatan', 100)->default('Anggota Biasa');
            $table->enum('status', ['pending', 'aktif', 'ditolak'])->default('pending');
            $table->date('tanggal_daftar');
            $table->unsignedInteger('diproses_oleh')->nullable();

            $table->unique(['id_mahasiswa', 'id_ukm'], 'uq_mahasiswa_ukm');
            $table->foreign('id_mahasiswa')->references('id_mahasiswa')->on('mahasiswa')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('id_ukm')->references('id_ukm')->on('ukm')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('diproses_oleh')->references('id_mahasiswa')->on('mahasiswa')->nullOnDelete()->cascadeOnUpdate();
        });

        Schema::create('kegiatan', function (Blueprint $table) {
            $table->increments('id_kegiatan');
            $table->unsignedInteger('id_ukm');
            $table->string('nama_kegiatan', 150);
            $table->date('tanggal');
            $table->string('lokasi', 150);
            $table->text('deskripsi');

            $table->foreign('id_ukm')->references('id_ukm')->on('ukm')->cascadeOnDelete()->cascadeOnUpdate();
        });

        Schema::create('lomba', function (Blueprint $table) {
            $table->increments('id_lomba');
            $table->unsignedInteger('id_user');
            $table->string('nama_lomba', 150);
            $table->string('penyelenggara', 150);
            $table->date('tenggat_daftar');
            $table->string('tautan', 255);

            $table->foreign('id_user')->references('id_user')->on('user')->cascadeOnDelete()->cascadeOnUpdate();
        });

        Schema::create('detail_lomba_ukm', function (Blueprint $table) {
            $table->unsignedInteger('id_lomba');
            $table->unsignedInteger('id_ukm');

            $table->primary(['id_lomba', 'id_ukm']);
            $table->foreign('id_lomba')->references('id_lomba')->on('lomba')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('id_ukm')->references('id_ukm')->on('ukm')->cascadeOnDelete()->cascadeOnUpdate();
        });

        Schema::create('partisipasi', function (Blueprint $table) {
            $table->increments('id_partisipasi');
            $table->unsignedInteger('id_mahasiswa');
            $table->unsignedInteger('id_kegiatan')->nullable();
            $table->unsignedInteger('id_lomba')->nullable();
            $table->string('peran', 100);
            $table->string('hasil_capaian', 150);
            $table->string('file_sertifikat', 255)->nullable();
            $table->integer('poin_skpi')->default(0);
            $table->enum('status', ['pending', 'diverifikasi', 'valid'])->default('pending');
            $table->unsignedInteger('diverifikasi_oleh')->nullable();
            $table->unsignedInteger('divalidasi_oleh')->nullable();

            $table->foreign('id_mahasiswa')->references('id_mahasiswa')->on('mahasiswa')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('id_kegiatan')->references('id_kegiatan')->on('kegiatan')->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('id_lomba')->references('id_lomba')->on('lomba')->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('diverifikasi_oleh')->references('id_mahasiswa')->on('mahasiswa')->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('divalidasi_oleh')->references('id_dosen')->on('dosen')->nullOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partisipasi');
        Schema::dropIfExists('detail_lomba_ukm');
        Schema::dropIfExists('lomba');
        Schema::dropIfExists('kegiatan');
        Schema::dropIfExists('keanggotaan');
        Schema::dropIfExists('ukm');
        Schema::dropIfExists('mahasiswa');
        Schema::dropIfExists('dosen');
        Schema::dropIfExists('admin');
        Schema::dropIfExists('user');
    }
};
