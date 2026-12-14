<?php

namespace Tests\Feature\Admin;

use App\Filament\Resources\Videos\Pages\ManageVideos;
use App\Models\User;
use App\Models\Video;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class VideoResourceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::fake('local');
        $this->actingAs(User::factory()->create());
    }

    public function test_vendor_uploads_a_video(): void
    {
        Livewire::test(ManageVideos::class)
            ->callAction(TestAction::make('create'), data: [
                'title' => 'Bazin riche bleu nuit',
                'video' => [self::fakeMp4('bazin.mp4')],
            ])
            ->assertHasNoFormErrors();

        $video = Video::query()->sole();

        $this->assertSame('Bazin riche bleu nuit', $video->title);
        $this->assertTrue($video->is_active);
        $this->assertNotNull($video->videoFile());
    }

    public function test_non_video_files_are_rejected(): void
    {
        Livewire::test(ManageVideos::class)
            ->callAction(TestAction::make('create'), data: [
                'title' => 'Faux fichier',
                'video' => [UploadedFile::fake()->create('document.pdf', 100, 'application/pdf')],
            ])
            ->assertHasFormErrors(['video']);

        $this->assertDatabaseCount('videos', 0);
    }

    public function test_video_file_is_required(): void
    {
        Livewire::test(ManageVideos::class)
            ->callAction(TestAction::make('create'), data: ['title' => 'Sans fichier'])
            ->assertHasFormErrors(['video' => 'required']);
    }

    /**
     * Fichier MP4 minimal (boîte « ftyp ») : reconnu comme video/mp4 par la détection MIME.
     */
    private static function fakeMp4(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, "\x00\x00\x00\x18ftypmp42\x00\x00\x00\x00mp42isom\x00\x00\x00\x08free")->mimeType('video/mp4');
    }
}
