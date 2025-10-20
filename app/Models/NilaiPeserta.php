<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiPeserta extends Model
{
    use HasFactory;

    protected $table = 'nilai_peserta'; // pastikan ini sama persis dengan nama tabel
    protected $primaryKey = 'id_nilai';

    protected $fillable = [
        'id_perusahaan',
        'id_kriteria',
        'id_kelas', // opsional, jika ingin menyimpan nilai per kelas
        'id_subkriteria', // opsional, jika ingin menyimpan nilai per sub-kriteria
        'nilai',
    ];

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan', 'id_perusahaan');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class, 'id_kriteria', 'id_kriteria');
    }

    public function subKriteria()
{
    return $this->belongsTo(SubKriteria::class, 'id_subkriteria');
}

}
