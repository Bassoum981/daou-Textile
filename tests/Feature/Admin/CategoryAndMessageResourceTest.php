<?php

namespace Tests\Feature\Admin;

use App\Filament\Resources\Categories\Pages\ManageCategories;
use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\ContactMessages\Pages\ManageContactMessages;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Product;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CategoryAndMessageResourceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_category_with_products_is_not_deleted(): void
    {
        $category = Category::factory()->create();
        Product::factory()->for($category)->create();

        Livewire::test(ManageCategories::class)
            ->callAction(TestAction::make('delete')->table($category));

        $this->assertModelExists($category);
    }

    public function test_empty_category_is_deleted(): void
    {
        $category = Category::factory()->create();

        Livewire::test(ManageCategories::class)
            ->callAction(TestAction::make('delete')->table($category));

        $this->assertModelMissing($category);
    }

    public function test_messages_are_read_only_and_can_be_marked_as_read(): void
    {
        $message = ContactMessage::factory()->create();

        $this->assertFalse(ContactMessageResource::canCreate());
        $this->assertFalse(ContactMessageResource::canEdit($message));
        $this->assertSame('1', ContactMessageResource::getNavigationBadge());

        Livewire::test(ManageContactMessages::class)
            ->callAction(TestAction::make('markAsRead')->table($message));

        $this->assertTrue($message->fresh()->isRead());
        $this->assertNull(ContactMessageResource::getNavigationBadge());
    }
}
