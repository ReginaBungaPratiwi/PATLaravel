<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMuridTable extends Migration
{
    public function up()
    {
        
        Schema::create('murid', function (Blueprint $table) {
    $table->string('nis')->primary();
    $table->string('nama');
    $table->string('kelas');
    $table->string('no_telp')->nullable();
    $table->enum('jenis_kelamin',['L','P']);
    $table->date('tgl_lahir');
    $table->string('username_user');
    $table->timestamps();

    $table->foreign('username_user')->references('username')->on('users')->cascadeOnDelete();
});

    }

    public function down()
    {
        Schema::dropIfExists('murid');
    }
}