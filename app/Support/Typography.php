<?php

namespace App\Support;

/**
 * Règles typographiques françaises appliquées aux textes affichés (y compris ceux saisis dans l'admin) :
 * les signes doubles ne doivent jamais se retrouver seuls en début de ligne.
 */
final class Typography
{
    /** Espace insécable. */
    public const string NBSP = "\u{00A0}";

    /** Espace fine insécable. */
    public const string NARROW_NBSP = "\u{202F}";

    public static function fr(?string $text): string
    {
        if ($text === null || $text === '') {
            return '';
        }

        return preg_replace(
            [
                '/[ \t\x{00A0}\x{202F}]+([;!?])/u',   // « Bonjour ! » → espace fine avant ; ! ?
                '/[ \t\x{00A0}\x{202F}]+([:»])/u',    // « Prix : » → espace insécable avant : et »
                '/«[ \t\x{00A0}\x{202F}]+/u',         // « Texte » → espace insécable après «
            ],
            [
                self::NARROW_NBSP.'$1',
                self::NBSP.'$1',
                '«'.self::NBSP,
            ],
            $text,
        ) ?? $text;
    }
}
