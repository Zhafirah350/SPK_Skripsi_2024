<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $table = 'kriteria';
    protected $primaryKey = 'id_kriteria';
    protected $fillable = ['kode_kriteria', 'nama_kriteria', 'kategori', 'rank', 'tipe', 'keterangan'];
    const TYPE_BENEFIT = 'benefit';
    const TYPE_COST = 'cost';


    public function sub_kriteria()
    {
        return $this->hasMany(SubKriteria::class, 'id_kriteria', 'id_kriteria');
    }

    public function nilai()
    {
        return $this->hasMany(NilaiPeserta::class, 'id_kriteria');
    }

    public function isBenefit()
    {
        return $this->kategori === self::TYPE_BENEFIT;
    }

    public function isCost()
    {
        return $this->kategori === self::TYPE_COST;
    }
}
