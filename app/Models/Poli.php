<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Poli extends Model
{
    use HasFactory;

    protected $table = 'poli';
    protected $primaryKey = 'id_poli';
    protected $fillable = ['nama_poli', 'keterangan'];

    public function dokter()
    {
        return $this->hasMany(DokterDetail::class, 'id_poli', 'id_poli');
    }
}
