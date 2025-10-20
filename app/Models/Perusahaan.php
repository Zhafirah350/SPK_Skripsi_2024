<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perusahaan extends Model
{
    use HasFactory;

    protected $table = 'perusahaan';
    protected $primaryKey = 'id_perusahaan';

    protected $fillable = [
        'kode_perusahaan',
        'nama_perusahaan',
        'nomor_wa',
    ];

    public function nilai()
    {
        return $this->hasMany(NilaiPeserta::class, 'id_perusahaan', 'id_perusahaan');
    }

    public function ranking()
    {
        return $this->hasOne(RankingPeserta::class, 'id_perusahaan', 'id_perusahaan');
    }

    public function kelas()
    {
        return $this->belongsToMany(Kelas::class, 'kelas_perusahaan', 'id_perusahaan', 'id_kelas')
        ->withTimestamps();
    }

    public function nilaiUntukKelas($id_kelas)
    {
        return $this->nilai()->where('id_kelas', $id_kelas);
    }
}
