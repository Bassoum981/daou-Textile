<?php

namespace App\Support;

/**
 * Normalisation des numéros de téléphone (Mali par défaut).
 */
final class PhoneNumber
{
    public const string DEFAULT_COUNTRY_CODE = '223';

    private const int LOCAL_NUMBER_LENGTH = 8;

    /**
     * « 75 09 08 97 », « 0022375090897 » ou « +223 75.09.08.97 » → « +22375090897 ».
     */
    public static function normalize(?string $number): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $number);

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }

        if (strlen($digits) === self::LOCAL_NUMBER_LENGTH) {
            $digits = self::DEFAULT_COUNTRY_CODE.$digits;
        }

        return '+'.$digits;
    }

    /**
     * Chiffres seuls, format attendu par https://wa.me/{numéro}.
     */
    public static function forWhatsapp(?string $number): ?string
    {
        $normalized = self::normalize($number);

        return $normalized === null ? null : ltrim($normalized, '+');
    }
}
