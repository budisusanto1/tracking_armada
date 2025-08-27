<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Armada extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'armada';
    protected $primaryKey = 'id_armada';

    protected $fillable = [
        'no_polisi',
        'tipe',
        'kapasitas',
        'status',
    ];

    /**
     * Get the driver associated with the armada.
     */
    public function driver()
    {
        return $this->hasOne(Driver::class, 'id_armada');
    }

    /**
     * Get the schedules for the armada.
     */
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'id_armada');
    }

    /**
     * Get the tracking data for the armada.
     */
    public function tracking()
    {
        return $this->hasMany(Tracking::class, 'id_armada');
    }

    /**
     * Get the notifications for the armada.
     */
    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'id_armada');
    }

    /**
     * Get the latest tracking position
     */
    public function latestTracking()
    {
        return $this->hasOne(Tracking::class, 'id_armada')->latest('waktu');
    }
}
