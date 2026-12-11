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
    Schema::create('kunjungans', function (Blueprint $table) {
        $table->id();

        $table->foreignId('mahasiswa_id')
              ->constrained('mahasiswa')
              ->cascadeOnDelete();

        $table->date('tanggal_kunjungan');
        $table->time('jam_kunjungan');

        $table->timestamps();

        $table->unique(
            ['mahasiswa_id', 'tanggal_kunjungan'],
            'unik_kunjungan_mahasiswa_per_hari'
        );
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kunjungans');
    }
};
