<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    protected $table = 'peserta';
    protected $primaryKey = 'id_peserta';
    protected $fillable = ['nama_peserta', 'keterangan'];

    public function nilai()
    {
        return $this->hasMany(NilaiPeserta::class, 'id_peserta');
    }

    public function ranking()
    {
        return $this->hasOne(RankingPeserta::class, 'id_peserta', 'id_peserta');
    }

}
