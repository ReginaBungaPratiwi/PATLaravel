<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    protected $table        = 'matapelajaran';
    protected $primaryKey   = 'kode';
    public    $incrementing = false;
    protected $keyType      = 'string';
    public    $timestamps   = true;

    protected $fillable = ['kode','mata_pelajaran'];

    public function guru()  { return $this->hasOne(Guru::class,  'kode_mata_pelajaran', 'kode'); }
    public function nilai() { return $this->hasMany(Nilai::class, 'kode_mata_pelajaran', 'kode'); }
}