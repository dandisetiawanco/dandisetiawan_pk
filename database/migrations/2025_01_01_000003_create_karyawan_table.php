<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('karyawan', function (Blueprint $table) {
            $table->id('Id');
            $table->string('Nama');
            $table->date('Tgl_Lahir');
            $table->decimal('Gaji', 15, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('karyawan');
    }
};
