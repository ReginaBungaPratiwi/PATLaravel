<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Murid extends Model
{
    protected $table        = 'murid';
    protected $primaryKey   = 'nis';
    public    $incrementing = false;
    protected $keyType      = 'string';
    public    $timestamps   = true;

    protected $fillable = [
        'nis','nama','kelas','no_telp','jenis_kelamin','tgl_lahir','username_user'
    ];

    public function user()  { return $this->belongsTo(User::class,'username_user','username'); }
    public function nilai() { return $this->hasMany(Nilai::class,'nis_murid','nis'); }
}