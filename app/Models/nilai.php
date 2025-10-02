<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table        = 'nilai';
    protected $primaryKey   = 'kode_nilai';
    public    $incrementing = false;
    protected $keyType      = 'string';
    public    $timestamps   = true;

    protected $fillable = [
        'kode_nilai','nip_guru','nis_murid','kode_mata_pelajaran',
        'nilai','predikat','semester'
    ];

    public function guru()          { return $this->belongsTo(Guru::class,         'nip_guru',          'nip'); }
    public function murid()         { return $this->belongsTo(Murid::class,        'nis_murid',         'nis'); }
    public function mataPelajaran() { return $this->belongsTo(MataPelajaran::class,'kode_mata_pelajaran','kode'); }
}