<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('kategori');
            $table->string('penanggung_jawab');
            $table->date('tanggal_mulai');
            $table->date('target_selesai');
            $table->enum('status', ['Akan Datang', 'Berlangsung', 'Selesai'])
                ->default('Akan Datang');
            $table->unsignedTinyInteger('progress')->default(0);
            $table->text('deskripsi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
