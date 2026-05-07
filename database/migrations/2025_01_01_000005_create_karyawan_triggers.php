<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('
            CREATE TRIGGER trg_karyawan_insert
            AFTER INSERT ON karyawan
            FOR EACH ROW
            BEGIN
                INSERT INTO tlog (Tanggal, Jam, Keterangan)
                VALUES (CURDATE(), CURTIME(), CONCAT("Data karyawan ditambahkan: ", NEW.Nama, " (ID: ", NEW.Id, ")"));
            END
        ');

        DB::unprepared('
            CREATE TRIGGER trg_karyawan_update
            AFTER UPDATE ON karyawan
            FOR EACH ROW
            BEGIN
                INSERT INTO tlog (Tanggal, Jam, Keterangan)
                VALUES (CURDATE(), CURTIME(), CONCAT("Data karyawan diubah: ", NEW.Nama, " (ID: ", NEW.Id, ")"));
            END
        ');

        DB::unprepared('
            CREATE TRIGGER trg_karyawan_delete
            AFTER DELETE ON karyawan
            FOR EACH ROW
            BEGIN
                INSERT INTO tlog (Tanggal, Jam, Keterangan)
                VALUES (CURDATE(), CURTIME(), CONCAT("Data karyawan dihapus: ", OLD.Nama, " (ID: ", OLD.Id, ")"));
            END
        ');
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_karyawan_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_karyawan_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_karyawan_delete');
    }
};
