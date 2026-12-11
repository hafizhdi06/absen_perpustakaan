<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kunjungans', function (Blueprint $table) {
            $table->string('nim_snapshot')->nullable()->after('mahasiswa_id');
            $table->string('nama_snapshot')->nullable()->after('nim_snapshot');
            $table->string('program_studi_snapshot')->nullable()->after('nama_snapshot');
        });

        // Simpan identitas mahasiswa untuk seluruh riwayat yang sudah ada.
        DB::table('kunjungans')
            ->join('mahasiswa', 'kunjungans.mahasiswa_id', '=', 'mahasiswa.id')
            ->update([
                'kunjungans.nim_snapshot' => DB::raw('mahasiswa.nim'),
                'kunjungans.nama_snapshot' => DB::raw('mahasiswa.nama'),
                'kunjungans.program_studi_snapshot' => DB::raw('mahasiswa.program_studi'),
            ]);

        // Putuskan FK lama yang memakai ON DELETE CASCADE.
        Schema::table('kunjungans', function (Blueprint $table) {
            $table->dropForeign(['mahasiswa_id']);
            $table->unsignedBigInteger('mahasiswa_id')->nullable()->change();
            $table->foreign('mahasiswa_id')
                ->references('id')
                ->on('mahasiswa')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        // Tetap izinkan NULL agar riwayat yang sudah dipisahkan tidak hilang.
        Schema::table('kunjungans', function (Blueprint $table) {
            $table->dropForeign(['mahasiswa_id']);
            $table->foreign('mahasiswa_id')
                ->references('id')
                ->on('mahasiswa')
                ->cascadeOnDelete();

            $table->dropColumn([
                'nim_snapshot',
                'nama_snapshot',
                'program_studi_snapshot',
            ]);
        });
    }
};
