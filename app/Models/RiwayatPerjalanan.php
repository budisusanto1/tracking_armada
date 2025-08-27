<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RiwayatPerjalanan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'riwayat_perjalanan';
    protected $primaryKey = 'id_riwayat';

    protected $fillable = [
        'id_jadwal',
        'jarak_tempuh',
        'waktu_mulai',
        'waktu_selesai',
        'keterangan',
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
        'jarak_tempuh' => 'decimal:2',
    ];

    /**
     * Get the schedule that owns the travel history.
     */
    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'id_jadwal');
    }
}
