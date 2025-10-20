<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas'; // Nama tabel
    protected $primaryKey = 'id_kelas'; // Primary key khusus
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'kode_kelas', // Kode unik untuk kelas
        'nama_kelas',
    ];

    // Relasi many-to-many dengan perusahaan
    public function perusahaan()
    {
        return $this->belongsToMany(Perusahaan::class, 'kelas_perusahaan', 'id_kelas', 'id_perusahaan');
    }
}
