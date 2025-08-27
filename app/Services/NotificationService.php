<?php

namespace App\Services;

use App\Mail\EmailVerificationMail;
use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public static function sendEmailVerification(User $user): void
    {
        $token = $user->generateEmailVerificationToken();
        $verificationUrl = route('verification.verify', $token);
        Mail::to($user->email)->send(new EmailVerificationMail($user, $verificationUrl));
    }

    public static function sendOtp(User $user, string $otp): void
    {
        // Try SMS if Twilio configured; fallback to email
        $sid = config('services.twilio.sid');
        $token = config('services.twilio.token');
        $from = config('services.twilio.from');

        if ($sid && $token && $from && $user->phone) {
            try {
                $client = new \Twilio\Rest\Client($sid, $token);
                $client->messages->create($user->phone, [
                    'from' => $from,
                    'body' => "Kode OTP Anda: {$otp} (berlaku 10 menit)"
                ]);
                return;
            } catch (\Throwable $e) {
                // fall through to email
            }
        }

        Mail::to($user->email)->send(new OtpMail($user, $otp));
    }
}


