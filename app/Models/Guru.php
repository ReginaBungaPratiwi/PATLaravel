<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table        = 'guru';
    protected $primaryKey   = 'nip';
    public    $incrementing = false;
    protected $keyType      = 'string';
    public    $timestamps   = true;

    protected $fillable = [
        'nip','nama','email','no_telp','jenis_kelamin','tgl_lahir',
        'username_user','kode_mata_pelajaran'
    ];

    public function user()          { return $this->belongsTo(User::class,'username_user','username'); }
    public function mataPelajaran() { return $this->belongsTo(MataPelajaran::class,'kode_mata_pelajaran','kode'); }
}