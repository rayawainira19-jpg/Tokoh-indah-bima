<?php

namespace App\Services;

use App\Models\PhoneVerification;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PhoneVerificationService
{
    public const MAX_ATTEMPTS = 5;
    public const CODE_LIFETIME_MINUTES = 10;
    public const RESEND_COOLDOWN_SECONDS = 60;

    public function __construct(private readonly FonnteWhatsApp $whatsapp)
    {
    }

    /**
     * Returns one of: already_verified, cooldown, sent, failed.
     */
    public function send(User $user): string
    {
        if ($user->hasVerifiedPhone()) {
            return 'already_verified';
        }

        if (blank($user->phone)) {
            return 'failed';
        }

        $verification = PhoneVerification::firstOrNew(['user_id' => $user->id]);

        if ($verification->exists && $verification->sent_at
            && $verification->sent_at->gt(now()->subSeconds(self::RESEND_COOLDOWN_SECONDS))) {
            return 'cooldown';
        }

        $code = (string) random_int(100000, 999999);

        $verification->fill([
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(self::CODE_LIFETIME_MINUTES),
            'sent_at' => null,
            'attempts' => 0,
        ]);
        $verification->save();

        if (! $this->whatsapp->sendVerificationCode($user->phone, $code)) {
            $verification->delete();

            return 'failed';
        }

        $verification->update(['sent_at' => now()]);

        return 'sent';
    }

    /**
     * Returns one of: verified, missing, expired, attempts_exceeded, invalid.
     */
    public function verify(User $user, string $code): string
    {
        $verification = PhoneVerification::where('user_id', $user->id)->first();

        if (! $verification) {
            return 'missing';
        }

        if ($verification->expires_at->isPast()) {
            $verification->delete();

            return 'expired';
        }

        if ($verification->attempts >= self::MAX_ATTEMPTS) {
            return 'attempts_exceeded';
        }

        if (! Hash::check($code, $verification->code_hash)) {
            $verification->increment('attempts');

            return $verification->attempts >= self::MAX_ATTEMPTS
                ? 'attempts_exceeded'
                : 'invalid';
        }

        $user->forceFill(['phone_verified_at' => now()])->save();
        $verification->delete();

        return 'verified';
    }
}
