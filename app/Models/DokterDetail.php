<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DokterDetail extends Model
{
    use HasFactory;

    protected $table = 'dokter_detail';
    protected $primaryKey = 'id_dokter';
    protected $fillable = ['id_dokter', 'id_poli', 'spesialisasi', 'jadwal_praktik'];

    public function poli()
    {
        return $this->belongsTo(Poli::class, 'id_poli', 'id_poli');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_dokter', 'id_user');
    }
}
