<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmisTables extends Migration
{
    public function up()
    {
        // Semesters
        Schema::create("semesters", function (Blueprint $table) {
            $table->id();
            $table
                ->enum("status", ["on-going", "ended", "draft", "delete"])
                ->default("draft");
            $table->date("tanggal_mulai")->comment("Format: Y-m-d");
            $table
                ->date("tanggal_selesai")
                ->nulllable()
                ->comment("Format: Y-m-d");
            $table->string("tahun_ajaran", 9)->comment("Format: yyyy/yyyy");
            $table
                ->enum("semester", [1, 2])
                ->comment("Format: Ganjil (1). Genap (2)");
            $table->timestamps();
            $table->softDeletes();
        });

        // Periodes
        Schema::create("periodes", function (Blueprint $table) {
            $table->id();
            $table
                ->enum("status", ["on-going", "ended", "draft", "delete"])
                ->default("draft");
            $table->tinyInteger("bulan")->unsigned();
            $table->year("tahun");
            $table->timestamps();
            $table->softDeletes();
        });

        // Kurikulums
        Schema::create("kurikulums", function (Blueprint $table) {
            $table->id();
            $table
                ->enum("status", ["active", "inactive", "delete"])
                ->default("useable");
            $table->string("nama_kurikulum", 100);
            $table->string("berkas")->nullable()->comment("PDF file path");
            $table->text("deskripsi")->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Pendidiks
        Schema::create("pendidiks", function (Blueprint $table) {
            $table->id();
            $table
                ->enum("status", ["active", "inactive", "delete"])
                ->default("active");
            $table->string("nspq");
            $table->string("nip")->unique();
            $table->string("password");
            $table->string("nama_pendidik");
            $table->string("foto_pendidik")->nullable();
            $table->string("telepon_pendidik")->nullable();
            $table->string("role")->nullable()->default("pendidik");
            $table->string("descriptor")->nullable();
            $table->string("email_pendidik")->nullable();
            $table->decimal("upah_harian", 12, 2)->nullable();
            $table->string("jabatan")->nullable();
            $table->decimal("tunjangan_jabatan", 12, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Santris
        Schema::create("santris", function (Blueprint $table) {
            $table->id();
            $table
                ->enum("status", ["active", "inactive", "delete"])
                ->default("active");
            $table->string("nspq");
            $table->string("nis")->unique();
            $table->string("password");
            $table->string("nama_santri");
            $table->string("foto_santri")->nullable();
            $table->string("telepon_santri")->nullable();
            $table->string("role")->nullable()->default("santri");
            $table->string("descriptor")->nullable();
            $table->string("email_santri")->nullable();
            $table->decimal("tarif_spp", 12, 2)->nullable();
            $table->string("nama_rombel")->nullable();
            $table->foreignId("rombel_id")->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // SesiPembelajarans
        Schema::create("sesi_pembelajarans", function (Blueprint $table) {
            $table->id();
            $table
                ->enum("status", ["active", "inactive", "delete"])
                ->default("active");
            $table->string("nspq");
            $table->string("nama_sesi");
            $table->time("jam_mulai");
            $table->time("jam_selesai");
            $table->timestamps();
            $table->softDeletes();
        });

        // Rombels
        Schema::create("rombels", function (Blueprint $table) {
            $table->id();
            $table->string("nama_rombel");
            $table
                ->enum("status", ["active", "inactive", "delete"])
                ->default("active");
            $table->string("nspq");
            $table->foreignId("nip");
            $table->foreignId("sesi_pembelajaran_id");
            $table->foreignId("kurikulum_id");
            $table->text("deskripsi")->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // AbsensiPendidiks
        Schema::create("absen_pendidiks", function (Blueprint $table) {
            $table->id();
            $table->enum("status", ["h", "i", "s", "a"])->default("h");
            $table->string("nspq");
            $table->foreignId("nip");
            $table->foreignId("sesi_pembelajaran_id");
            $table->foreignId("periode_id");
            $table->foreignId("semester_id");
            $table->date("tanggal_absen");
            $table->time("absen_masuk")->nullable();
            $table->time("absen_pulang")->nullable();
            $table->timestamps();
        });

        // AbsensiSantris
        Schema::create("absen_santris", function (Blueprint $table) {
            $table->id();
            $table->enum("status", ["h", "i", "s", "a"])->default("h");
            $table->string("nspq");
            $table->foreignId("nis");
            $table->foreignId("sesi_pembelajaran_id");
            $table->foreignId("periode_id");
            $table->foreignId("semester_id");
            $table->date("tanggal_absen");
            $table->time("absen_masuk")->nullable();
            $table->time("absen_pulang")->nullable();
            $table->timestamps();
        });

        // Gaji
        Schema::create("gajis", function (Blueprint $table) {
            $table->id();
            $table
                ->enum("status", ["on-process", "done", "delete"])
                ->default("on-process");
            $table->foreignId("nip");
            $table->string("nspq");
            $table->date("tanggal_gaji");
            $table->foreignId("periode_id");
            $table->decimal("upah_harian", 12, 2)->nullable();
            $table->string("jabatan")->nullable();
            $table->decimal("tunjangan_jabatan", 12, 2)->nullable();
            $table->integer("total_absensi")->nullable();
            $table->decimal("bisaroh", 12, 2)->nullable();
            $table->decimal("bonus", 12, 2)->default(0)->nullable();
            $table->decimal("total", 12, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Spp
        Schema::create("spps", function (Blueprint $table) {
            $table->id();
            $table
                ->enum("status", ["on-process", "done", "delete"])
                ->default("on-process");
            $table->foreignId("nis");
            $table->string("nspq");
            $table->date("tanggal_bayar");
            $table->foreignId("periode_id");
            $table->decimal("total", 12, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Keuangan
        Schema::create("keuangans", function (Blueprint $table) {
            $table->id();
            $table
                ->enum("status", ["on-process", "done", "delete"])
                ->default("on-process");
            $table->string("nspq");
            $table->decimal("pemasukan", 15, 2)->default(0)->nullable();
            $table->decimal("pengeluaran", 15, 2)->default(0)->nullable();
            $table->date("tanggal_transaksi");
            $table->decimal("saldo_akhir", 15, 2)->nullable();
            $table->foreignId("periode_id");
            $table->string("deskripsi")->nullable();
            $table
                ->enum("jenis_transaksi", ["spp", "gaji", "other"])
                ->nullable();
            $table
                ->string("kode_transaksi")
                ->nullable()
                ->comment("ID dari tabel terkait");
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists("keuangans");
        Schema::dropIfExists("spps");
        Schema::dropIfExists("gajis");
        Schema::dropIfExists("absen_santris");
        Schema::dropIfExists("absen_pendidiks");
        Schema::dropIfExists("rombels");
        Schema::dropIfExists("sesi_pembelajarans");
        Schema::dropIfExists("santris");
        Schema::dropIfExists("pendidiks");
        Schema::dropIfExists("kurikulums");
        Schema::dropIfExists("periodes");
        Schema::dropIfExists("semesters");
        Schema::dropIfExists("users");
    }
}
