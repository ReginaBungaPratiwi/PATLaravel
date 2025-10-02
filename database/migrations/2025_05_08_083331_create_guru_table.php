<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGuruTable extends Migration
{
    public function up(): void
    {
        

    Schema::create('guru', function (Blueprint $table) {
    $table->string('nip')->primary();
    $table->string('nama');
    $table->string('email')->unique();
    $table->string('no_telp')->nullable();
    $table->enum('jenis_kelamin',['L','P']);
    $table->date('tgl_lahir');
    $table->string('username_user');
    $table->string('kode_mata_pelajaran')->nullable();
    $table->timestamps();

    $table->foreign('username_user')->references('username')->on('users')->cascadeOnDelete();
    $table->foreign('kode_mata_pelajaran')->references('kode')->on('matapelajaran')->nullOnDelete();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('guru');
    }
} 