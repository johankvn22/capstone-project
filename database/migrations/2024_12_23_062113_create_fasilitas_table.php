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
        Schema::create('fasilitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_bangunan')->constrained('bangunans')->cascadeOnDelete();
            $table->boolean('penjaga_kos')->default(false);
            $table->boolean('ruang_tamu')->default(false);
            $table->boolean('dapur')->default(false);
            $table->boolean('kulkas')->default(false);
            $table->boolean('dispenser')->default(false);
            $table->boolean('cctv')->default(false);
            $table->boolean('jemuran')->default(false);
            $table->boolean('balkon')->default(false);
           
            $table->boolean('wifi')->default(false);
            $table->boolean('ac')->default(false);
            $table->boolean('kasur')->default(false);
            $table->boolean('lemari_baju')->default(false);
            $table->boolean('meja')->default(false);
            $table->boolean('kursi')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fasilitas');
    }
};
