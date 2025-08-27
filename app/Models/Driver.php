<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Driver extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'driver';
    protected $primaryKey = 'id_driver';

    protected $fillable = [
        'id_user',
        'id_armada',
        'kontak',
    ];

    /**
     * Get the user that owns the driver.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    /**
     * Get the armada that owns the driver.
     */
    public function armada()
    {
        return $this->belongsTo(Armada::class, 'id_armada');
    }
}
