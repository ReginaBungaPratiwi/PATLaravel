<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNilaiTable extends Migration
{
    public function up(): void
    {
        Schema::create('nilai', function (Blueprint $table) {
    $table->string('kode_nilai')->primary();
    $table->string('nip_guru')->nullable();
    $table->string('nis_murid');
    $table->string('kode_mata_pelajaran');
    $table->float('nilai')->nullable();
    $table->string('predikat')->nullable();
    $table->string('semester')->nullable();
    $table->timestamps();

    $table->foreign('nip_guru')->references('nip')->on('guru')->cascadeOnDelete();
    $table->foreign('nis_murid')->references('nis')->on('murid')->cascadeOnDelete();
    $table->foreign('kode_mata_pelajaran')->references('kode')->on('matapelajaran')->cascadeOnDelete();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('nilai');
    }
}