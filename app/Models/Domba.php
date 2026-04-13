<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Domba extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'domba';

    protected $fillable = [
        'nomor_ear_tag',
        'nama',
        'jenis_kelamin',
        'ras',
        'tanggal_lahir',
        'berat_badan',
        'tinggi_badan',
        'induk_jantan_id',
        'induk_betina_id',
        'catatan_kesehatan',
        'status',
        'foto',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    // Relasi ke induk jantan
    public function indukJantan()
    {
        return $this->belongsTo(Domba::class, 'induk_jantan_id');
    }

    // Relasi ke induk betina
    public function indukBetina()
    {
        return $this->belongsTo(Domba::class, 'induk_betina_id');
    }

    // Riwayat breeding sebagai jantan
    public function breedingJantan()
    {
        return $this->hasMany(BreedingHistory::class, 'domba_jantan_id');
    }

    // Riwayat breeding sebagai betina
    public function breedingBetina()
    {
        return $this->hasMany(BreedingHistory::class, 'domba_betina_id');
    }

    // Hitung umur dalam bulan
    public function getUmurAttribute()
    {
        return $this->tanggal_lahir->diffInMonths(now());
    }
}
