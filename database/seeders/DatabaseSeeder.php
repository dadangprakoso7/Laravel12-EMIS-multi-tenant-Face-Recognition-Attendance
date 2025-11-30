<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Nonaktifkan foreign key check secara manual untuk SQLite
        if (DB::connection() instanceof \Illuminate\Database\SQLiteConnection) {
            DB::statement("PRAGMA foreign_keys = OFF;");
        }

        // Kosongkan tabel dalam urutan yang benar (child dulu baru parent)
        $tables = [
            "santris",
            "rombels",
            "absen_santris",
            "absen_pendidiks",
            "gajis",
            "spps",
            "keuangans",
            "sesi_pembelajarans",
            "pendidiks",
            "kurikulums",
            "periodes",
            "semesters",
            "users",
        ];

        foreach ($tables as $table) {
            DB::table($table)->delete();
        }

        // Reset auto-increment
        if (DB::connection() instanceof \Illuminate\Database\SQLiteConnection) {
            DB::statement("DELETE FROM sqlite_sequence");
        }

        // Aktifkan kembali foreign key check untuk SQLite
        if (DB::connection() instanceof \Illuminate\Database\SQLiteConnection) {
            DB::statement("PRAGMA foreign_keys = ON;");
        }

        // Seed Users
        $adminId = DB::table("users")->insertGetId([
            "status" => "active",
            "name" => "Admin EMIS",
            "email" => "admin@emis.test",
            "email_verified_at" => now(),
            "password" => Hash::make("dadang"),
            "role" => "admin",
            "alamat" => "Jl. Pendidikan No. 123",
            "telepon" => "089521350469",
            "nspq" => "",
            "created_at" => now(),
            "updated_at" => now(),
        ]);

        $lpqId = DB::table("users")->insertGetId([
            "status" => "active",
            "name" => "LPQ Al-Barokah",
            "email" => "dadangprakoso7@gmail.com",
            "email_verified_at" => now(),
            "password" => Hash::make("dadang"),
            "role" => "lpq",
            "alamat" => "Jl. Wonorejo 4 no 56",
            "telepon" => "089521350469",
            "nspq" => "411235780395",
            "created_at" => now(),
            "updated_at" => now(),
        ]);

        // Seed Semesters
        $semester1Id = DB::table("semesters")->insertGetId([
            "status" => "ended",
            "tanggal_mulai" => "2024-07-01",
            "tanggal_selesai" => "2024-12-20",
            "tahun_ajaran" => "2024/2025",
            "semester" => 1,
            "created_at" => now(),
            "updated_at" => now(),
        ]);

        $semester2Id = DB::table("semesters")->insertGetId([
            "status" => "ended",
            "tanggal_mulai" => "2025-01-06",
            "tanggal_selesai" => "2025-06-30",
            "tahun_ajaran" => "2024/2025",
            "semester" => 2,
            "created_at" => now(),
            "updated_at" => now(),
        ]);

        $semester1Id = DB::table("semesters")->insertGetId([
            "status" => "on-going",
            "tanggal_mulai" => "2025-07-01",
            "tanggal_selesai" => "2025-12-20",
            "tahun_ajaran" => "2025/2026",
            "semester" => 1,
            "created_at" => now(),
            "updated_at" => now(),
        ]);

        $semester2Id = DB::table("semesters")->insertGetId([
            "status" => "draft",
            "tanggal_mulai" => "2026-01-06",
            "tanggal_selesai" => "2026-06-30",
            "tahun_ajaran" => "2025/2026",
            "semester" => 2,
            "created_at" => now(),
            "updated_at" => now(),
        ]);

        // Seed Periodes
        $periodeIds = [];
        for ($i = 1; $i <= 12; $i++) {
            $status = $i == 7 ? "on-going" : ($i < 7 ? "ended" : "draft");
            $periodeIds[$i] = DB::table("periodes")->insertGetId([
                "status" => $status,
                "bulan" => $i,
                "tahun" => 2025,
                "created_at" => now(),
                "updated_at" => now(),
            ]);
        }

        // Seed Kurikulums
        $kurikulum1Id = DB::table("kurikulums")->insertGetId([
            "status" => "active",
            "nama_kurikulum" => "Kurikulum Tahfidz Standard",
            "berkas" => "kurikulum/tahfidz-standard.pdf",
            "deskripsi" => "Kurikulum standar untuk program tahfidz Quran",
            "created_at" => now(),
            "updated_at" => now(),
        ]);

        $kurikulum2Id = DB::table("kurikulums")->insertGetId([
            "status" => "active",
            "nama_kurikulum" => "Kurikulum Bahasa Arab",
            "berkas" => "kurikulum/bahasa-arab.pdf",
            "deskripsi" => "Kurikulum pembelajaran bahasa Arab dasar",
            "created_at" => now(),
            "updated_at" => now(),
        ]);

        $kurikulum3Id = DB::table("kurikulums")->insertGetId([
            "status" => "inactive",
            "nama_kurikulum" => "Kurikulum Tahsin Legacy",
            "berkas" => "kurikulum/tahsin-legacy.pdf",
            "deskripsi" => "Kurikulum tahsin versi lama (tidak digunakan lagi)",
            "created_at" => now(),
            "updated_at" => now(),
        ]);

        // Seed Pendidiks
        $pendidikIds = [];
        $jabatan = ["Ustadz", "Ustadzah", "Mudarris", "Murabbi"];

        for ($i = 1; $i <= 5; $i++) {
            $pendidikIds[$i] = DB::table("pendidiks")->insertGetId([
                "status" => "active",
                "nspq" => "411235780395",
                "nip" =>
                    "411235780395" . "02" . str_pad($i, 4, "0", STR_PAD_LEFT),
                "password" => Hash::make("dadang"),
                "nama_pendidik" => "Pendidik " . $i,
                "foto_pendidik" => "foto/pendidik/" . $i . ".jpg",
                "telepon_pendidik" => "08" . rand(100000000, 999999999),
                "email_pendidik" => "pendidik" . $i . "@emis.test",
                "upah_harian" => rand(100000, 300000),
                "jabatan" => $jabatan[array_rand($jabatan)],
                "tunjangan_jabatan" => rand(50000, 200000),
                "created_at" => now(),
                "updated_at" => now(),
            ]);
        }

        // Seed SesiPembelajarans
        $sesiPagiId = DB::table("sesi_pembelajarans")->insertGetId([
            "status" => "active",
            "nspq" => "411235780395",
            "nama_sesi" => "Pagi",
            "jam_mulai" => "07:00",
            "jam_selesai" => "10:00",
            "created_at" => now(),
            "updated_at" => now(),
        ]);

        $sesiSiangId = DB::table("sesi_pembelajarans")->insertGetId([
            "status" => "active",
            "nspq" => "411235780395",
            "nama_sesi" => "Siang",
            "jam_mulai" => "12:30",
            "jam_selesai" => "15:30",
            "created_at" => now(),
            "updated_at" => now(),
        ]);

        $sesiMalamId = DB::table("sesi_pembelajarans")->insertGetId([
            "status" => "inactive",
            "nspq" => "411235780395",
            "nama_sesi" => "Malam",
            "jam_mulai" => "18:00",
            "jam_selesai" => "21:00",
            "created_at" => now(),
            "updated_at" => now(),
        ]);

        // Seed Rombels
        $rombelIds = [];
        $rombelNames = ["Al-Fatih", "An-Nas", "Al-Ikhlas", "Al-Falaq"];

        for ($i = 1; $i <= 3; $i++) {
            $rombelIds[$i] = DB::table("rombels")->insertGetId([
                "nama_rombel" => $rombelNames[$i - 1],
                "status" => "active",
                "nspq" => "411235780395",
                "nip" => $pendidikIds[array_rand($pendidikIds)],
                "sesi_pembelajaran_id" =>
                    $i == 1
                        ? $sesiPagiId
                        : ($i == 2
                            ? $sesiSiangId
                            : $sesiMalamId),
                "kurikulum_id" => rand(1, 3),
                "deskripsi" =>
                    "Rombel " . $rombelNames[$i - 1] . " untuk tingkat dasar",
                "created_at" => now(),
                "updated_at" => now(),
            ]);
        }

        // Seed Santris
        for ($i = 1; $i <= 15; $i++) {
            DB::table("santris")->insert([
                "status" => "active",
                "nspq" => "411235780395",
                "nis" =>
                    "411235780395" . "01" . str_pad($i, 4, "0", STR_PAD_LEFT),
                "password" => Hash::make("dadang"),
                "nama_santri" => "Santri " . $i,
                "foto_santri" => "foto/santri/" . $i . ".jpg",
                "telepon_santri" => "08" . rand(100000000, 999999999),
                "email_santri" => "santri" . $i . "@emis.test",
                "tarif_spp" => rand(150000, 500000),
                "nama_rombel" => $rombelNames[array_rand($rombelNames)],
                "rombel_id" => $rombelIds[array_rand($rombelIds)],
                "created_at" => now(),
                "updated_at" => now(),
            ]);
        }
    }
}
