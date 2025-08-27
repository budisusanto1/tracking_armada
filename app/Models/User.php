<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'email',
        'phone',
        'photo',
        'password',
        'level',
        'is_email_verified',
        'is_phone_verified',
        'otp_code',
        'otp_expires_at',
        'email_verification_token',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_email_verified' => 'boolean',
            'is_phone_verified' => 'boolean',
            'otp_expires_at' => 'datetime',
        ];
    }

    /**
     * Get the driver associated with the user.
     */
    public function driver()
    {
        return $this->hasOne(Driver::class, 'id_user');
    }

    /**
     * Get the log activities for the user.
     */
    public function logActivities()
    {
        return $this->hasMany(LogActivity::class);
    }

    /**
     * Get user's photo URL
     */
    public function getPhotoUrlAttribute()
    {
        if ($this->photo) {
            return asset('storage/' . $this->photo);
        }
        return asset('images/default-avatar.png');
    }

    /**
     * Check if user is admin
     */
    public function isAdmin()
    {
        return $this->level == 1;
    }

    /**
     * Check if user is driver
     */
    public function isDriver()
    {
        return $this->level == 3;
    }

    /**
     * Check if user is operator
     */
    public function isOperator()
    {
        return $this->level == 2;
    }

    /**
     * Check if user is manager
     */
    public function isManager()
    {
        return $this->level == 4;
    }

    /**
     * Check if user is fully verified
     */
    public function isVerified()
    {
        return $this->is_email_verified && $this->is_phone_verified;
    }

    /**
     * Generate email verification token
     */
    public function generateEmailVerificationToken()
    {
        $this->email_verification_token = Str::random(64);
        $this->save();
        return $this->email_verification_token;
    }

    /**
     * Generate OTP code
     */
    public function generateOtpCode()
    {
        $this->otp_code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $this->otp_expires_at = now()->addMinutes(10);
        $this->save();
        return $this->otp_code;
    }

    /**
     * Verify OTP code
     */
    public function verifyOtpCode($otp)
    {
        if ($this->otp_code === $otp && $this->otp_expires_at && $this->otp_expires_at->isFuture()) {
            $this->is_phone_verified = true;
            $this->otp_code = null;
            $this->otp_expires_at = null;
            $this->save();
            return true;
        }
        return false;
    }

    /**
     * Mark email as verified
     */
    public function markEmailAsVerified()
    {
        $this->is_email_verified = true;
        $this->email_verification_token = null;
        $this->email_verified_at = now();
        $this->save();
    }
}
