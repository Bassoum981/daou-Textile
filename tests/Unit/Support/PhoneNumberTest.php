<?php

namespace Tests\Unit\Support;

use App\Support\PhoneNumber;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PhoneNumberTest extends TestCase
{
    /**
     * @return array<string, array{?string, ?string}>
     */
    public static function numbers(): array
    {
        return [
            'local à 8 chiffres' => ['75 09 08 97', '+22375090897'],
            'international avec +' => ['+223 75.09.08.97', '+22375090897'],
            'préfixe 00' => ['0022375090897', '+22375090897'],
            'Burkina Faso' => ['+226 70 12 34 56', '+22670123456'],
            'vide' => ['', null],
            'null' => [null, null],
        ];
    }

    #[DataProvider('numbers')]
    public function test_normalize(?string $input, ?string $expected): void
    {
        $this->assertSame($expected, PhoneNumber::normalize($input));
    }

    public function test_for_whatsapp_returns_digits_only(): void
    {
        $this->assertSame('22375090897', PhoneNumber::forWhatsapp('75 09 08 97'));
    }
}
