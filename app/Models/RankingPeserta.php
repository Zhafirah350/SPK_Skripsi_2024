<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RankingPeserta extends Model
{
    protected $table = 'ranking_peserta';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id_perusahaan',
        'id_kelas', // opsional kalau ingin disimpan
        'total_skor',
        'peringkat',
        'diskon', // opsional kalau ingin disimpan
    ];

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan', 'id_perusahaan');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }
}
