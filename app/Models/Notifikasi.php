<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notifikasi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'notifikasi';
    protected $primaryKey = 'id_notifikasi';

    protected $fillable = [
        'id_armada',
        'pesan',
        'waktu',
        'status',
    ];

    protected $casts = [
        'waktu' => 'datetime',
    ];

    /**
     * Get the armada that owns the notification.
     */
    public function armada()
    {
        return $this->belongsTo(Armada::class, 'id_armada');
    }
}
