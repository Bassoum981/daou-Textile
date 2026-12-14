<?php

namespace Tests\Unit\Support;

use App\Support\Typography;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class TypographyTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function texts(): array
    {
        $nbsp = Typography::NBSP;
        $thin = Typography::NARROW_NBSP;

        return [
            'deux-points' => ['Prix : 7 000', "Prix{$nbsp}: 7 000"],
            'point-virgule, exclamation, interrogation' => ['Oui ; bien sûr ! Vraiment ?', "Oui{$thin}; bien sûr{$thin}! Vraiment{$thin}?"],
            'guillemets' => ['« La qualité »', "«{$nbsp}La qualité{$nbsp}»"],
            'espaces multiples' => ['Note  :', "Note{$nbsp}:"],
            'sans espace : inchangé' => ['https://daoutextile.com?x=1', 'https://daoutextile.com?x=1'],
            'texte vide' => ['', ''],
        ];
    }

    #[DataProvider('texts')]
    public function test_french_spacing_is_applied(string $input, string $expected): void
    {
        $this->assertSame($expected, Typography::fr($input));
    }

    public function test_null_becomes_empty_string(): void
    {
        $this->assertSame('', Typography::fr(null));
    }
}
