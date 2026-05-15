<?php

namespace App\Services;

use App\Mail\OtpMail;
use App\Models\OtpVerification;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OtpService
{
    public function generateAndSend(User $user): void
    {
        // Delete all previous unused OTPs for this user
        OtpVerification::where('user_id', $user->id)
                        ->where('is_used', false)
                        ->delete();

        // Generate secure 6-digit OTP
        $otp = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        // Save to DB
        OtpVerification::create([
            'user_id'    => $user->id,
            'otp'        => $otp,
            'expires_at' => Carbon::now()->addMinutes(10),
            'is_used'    => false,
        ]);

        // Send email — log any errors so they don't fail silently
        try {
            Mail::to($user->email)->send(new OtpMail($otp, $user->name));
            Log::info('OTP sent to ' . $user->email . ' | OTP: ' . $otp);
        } catch (\Exception $e) {
            Log::error('OTP mail failed: ' . $e->getMessage());
        }
    }

    public function verify(User $user, string $enteredOtp): bool
    {
        $record = OtpVerification::where('user_id', $user->id)
                                  ->where('otp', $enteredOtp)
                                  ->where('is_used', false)
                                  ->latest()
                                  ->first();

        if (! $record)          return false;
        if ($record->isExpired()) return false;

        $record->update(['is_used' => true]);
        $user->update(['email_verified_at' => Carbon::now()]);

        return true;
    }
}