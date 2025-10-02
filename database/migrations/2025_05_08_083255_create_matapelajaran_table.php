<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMatapelajaranTable extends Migration
{
    public function up(): void
    {
        

       Schema::create('matapelajaran', function (Blueprint $table) {
    $table->string('kode')->primary();
    $table->string('mata_pelajaran');
    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('matapelajaran');
    }
} 