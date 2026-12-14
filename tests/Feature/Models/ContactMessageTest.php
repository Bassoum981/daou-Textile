<?php

namespace Tests\Feature\Models;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_read_at_cannot_be_mass_assigned(): void
    {
        $message = ContactMessage::create([
            'name' => 'Awa',
            'phone' => '+223 70 00 00 00',
            'message' => 'Bonjour',
            'read_at' => now(),
        ]);

        $this->assertFalse($message->isRead());
    }

    public function test_mark_as_read_and_unread_scope(): void
    {
        $message = ContactMessage::factory()->create();
        ContactMessage::factory()->read()->create();

        $this->assertSame([$message->id], ContactMessage::unread()->pluck('id')->all());

        $message->markAsRead();

        $this->assertTrue($message->fresh()->isRead());
        $this->assertSame(0, ContactMessage::unread()->count());
    }
}
