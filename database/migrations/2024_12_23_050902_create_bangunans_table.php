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
        Schema::create('bangunans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->constrained('users')->cascadeOnDelete();
            $table->unsignedBigInteger('id_record_log')->nullable();
            $table->enum('jenis',['kos','apartemen','kontrakan']);
            $table->string('nama');
            $table->enum('tipe',['putra','putri','campur']);
            $table->text('deskripsi');
            $table->text('peraturan');
            $table->integer('tahun_dibangun')->nullable();
            $table->integer('jumlah_laporan')->nullable();
            $table->enum('status',['pending','diterima','ditolak'])->default('pending');
            $table->enum('kategori',['rekomendasi','reguler'])->default('reguler');
            $table->integer('harga');
            $table->boolean('is_overkos')->default(false);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_nego')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bangunans');
    }
};
