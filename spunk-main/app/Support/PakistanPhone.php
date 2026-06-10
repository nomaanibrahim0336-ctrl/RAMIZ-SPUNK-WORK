<?php

namespace App\Support;

class PakistanPhone
{
    /**
     * Normalize a Pakistani phone number to +92XXXXXXXXXX format.
     */
    public static function normalize(?string $phone): ?string
    {
        if ($phone === null || trim($phone) === '') {
            return null;
        }

        $digits = preg_replace('/\D/', '', $phone) ?? '';

        if ($digits === '') {
            return null;
        }

        if (strlen($digits) === 12 && str_starts_with($digits, '92')) {
            $national = substr($digits, 2);

            return self::isValidNationalNumber($national) ? '+'.$digits : null;
        }

        if (strlen($digits) === 11 && str_starts_with($digits, '03')) {
            $national = substr($digits, 1);

            return self::isValidNationalNumber($national) ? '+92'.$national : null;
        }

        if (strlen($digits) === 10 && str_starts_with($digits, '3')) {
            return self::isValidNationalNumber($digits) ? '+92'.$digits : null;
        }

        return null;
    }

    public static function isValid(?string $phone): bool
    {
        return self::normalize($phone) !== null;
    }

    private static function isValidNationalNumber(string $national): bool
    {
        return (bool) preg_match('/^3\d{9}$/', $national);
    }
}
