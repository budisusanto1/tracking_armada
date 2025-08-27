<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Jadwal extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'jadwal';
    protected $primaryKey = 'id_jadwal';

    protected $fillable = [
        'id_armada',
        'tujuan',
        'waktu_berangkat',
        'estimasi_tiba',
    ];

    protected $casts = [
        'waktu_berangkat' => 'datetime',
        'estimasi_tiba' => 'datetime',
    ];

    /**
     * Get the armada that owns the schedule.
     */
    public function armada()
    {
        return $this->belongsTo(Armada::class, 'id_armada');
    }

    /**
     * Get the travel history for the schedule.
     */
    public function riwayatPerjalanan()
    {
        return $this->hasOne(RiwayatPerjalanan::class, 'id_jadwal');
    }
}
