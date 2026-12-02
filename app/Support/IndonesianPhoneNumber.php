<?php

namespace App\Support;

class IndonesianPhoneNumber
{
    /**
     * Normalize Indonesian mobile numbers to Fonnte's 62xxxxxxxx format.
     * Invalid values are returned in a form that will fail the controller's regex rule.
     */
    public static function normalize(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', trim((string) $phone)) ?? '';

        if (str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        } elseif (str_starts_with($digits, '62')) {
            $digits = substr($digits, 2);
        }

        return '62'.$digits;
    }
}
