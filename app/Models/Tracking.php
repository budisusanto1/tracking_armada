<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tracking extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tracking';
    protected $primaryKey = 'id_tracking';

    protected $fillable = [
        'id_armada',
        'latitude',
        'longitude',
        'waktu',
        'status',
    ];

    protected $casts = [
        'waktu' => 'datetime',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    /**
     * Get the armada that owns the tracking.
     */
    public function armada()
    {
        return $this->belongsTo(Armada::class, 'id_armada');
    }
}
