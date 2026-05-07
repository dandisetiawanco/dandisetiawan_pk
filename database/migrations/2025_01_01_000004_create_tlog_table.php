<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tlog', function (Blueprint $table) {
            $table->id('Id');
            $table->date('Tanggal');
            $table->time('Jam');
            $table->text('Keterangan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tlog');
    }
};
