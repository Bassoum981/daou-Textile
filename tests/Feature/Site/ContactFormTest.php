<?php

namespace Tests\Feature\Site;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Support\ShopSettings;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    private const string COMPONENT = 'contact-form';

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SettingSeeder::class);
        Mail::fake();
        RateLimiter::clear('contact-form:127.0.0.1');
    }

    private function fill(): Testable
    {
        return Livewire::test(self::COMPONENT)
            ->set('name', 'Awa Traoré')
            ->set('phone', '+223 70 00 00 00')
            ->set('message', 'Bonjour, avez-vous du bazin bleu en 10 mètres ?');
    }

    public function test_message_is_saved_and_emailed_to_the_shop(): void
    {
        app(ShopSettings::class)->update(['email' => 'boutique@example.test']);

        $this->fill()->call('send')->assertHasNoErrors()->assertSet('sent', true)->assertSee('Merci');

        $message = ContactMessage::sole();
        $this->assertSame('Awa Traoré', $message->name);
        Mail::assertQueued(ContactMessageReceived::class, fn ($mail) => $mail->hasTo('boutique@example.test') && $mail->contactMessage->is($message));
    }

    public function test_no_email_is_sent_when_the_shop_has_no_address(): void
    {
        $this->fill()->call('send')->assertHasNoErrors();

        $this->assertSame(1, ContactMessage::count());
        Mail::assertNothingQueued();
    }

    public function test_fields_are_validated_in_french(): void
    {
        Livewire::test(self::COMPONENT)
            ->set('phone', 'abc')
            ->set('message', 'court')
            ->call('send')
            ->assertHasErrors(['name' => 'required', 'phone' => 'regex', 'message' => 'min'])
            ->assertSee('Le champ nom est obligatoire.');

        $this->assertSame(0, ContactMessage::count());
    }

    public function test_honeypot_silently_drops_bots(): void
    {
        $this->fill()->set('website', 'http://spam.example')->call('send')->assertSet('sent', true);

        $this->assertSame(0, ContactMessage::count());
        Mail::assertNothingQueued();
    }

    public function test_sending_is_rate_limited_per_ip(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $this->fill()->call('send')->assertHasNoErrors();
        }

        $this->fill()->call('send')->assertHasErrors('message');

        $this->assertSame(3, ContactMessage::count());
    }
}
