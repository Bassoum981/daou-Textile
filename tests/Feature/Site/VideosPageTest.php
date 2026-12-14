<?php

namespace Tests\Feature\Site;

use App\Models\Product;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VideosPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_active_videos_are_listed_in_order_and_play_muted(): void
    {
        $this->videoWithFile(['title' => 'Bazin bleu', 'position' => 2]);
        $this->videoWithFile(['title' => 'Coton rouge', 'position' => 1]);
        $this->videoWithFile(['title' => 'Vidéo masquée', 'is_active' => false]);

        $this->get('/videos')
            ->assertOk()
            ->assertSeeInOrder(['Coton rouge', 'Bazin bleu'])
            ->assertDontSee('Vidéo masquée')
            ->assertSee('data-autoplay-video', false)
            ->assertSee('playsinline', false)
            ->assertDontSee('tiktok.com/player', false);
    }

    public function test_videos_are_described_as_schema_org_video_objects(): void
    {
        $this->videoWithFile(['title' => 'Bazin bleu']);

        $this->get('/videos')
            ->assertOk()
            ->assertSee('"@type":"VideoObject"', false)
            ->assertSee('"name":"Bazin bleu"', false)
            ->assertSee('"contentUrl":"', false)
            ->assertSee('"thumbnailUrl":"', false);
    }

    public function test_video_without_file_is_not_listed(): void
    {
        Video::factory()->create(['title' => 'Sans fichier']);

        $this->get('/videos')
            ->assertOk()
            ->assertDontSee('Sans fichier')
            ->assertSee('Les vidéos arrivent très bientôt');
    }

    public function test_video_links_to_its_product_only_when_visible(): void
    {
        $product = Product::factory()->create(['name' => 'Bazin riche Gold']);
        $archived = Product::factory()->archived()->create();
        $this->videoWithFile(['product_id' => $product->id]);
        $this->videoWithFile(['product_id' => $archived->id]);

        $this->get('/videos')
            ->assertOk()
            ->assertSee(route('products.show', $product->slug), false)
            ->assertDontSee(route('products.show', $archived->slug), false);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function videoWithFile(array $attributes = []): Video
    {
        $video = Video::factory()->create($attributes);
        $video->addMedia(self::fakeMp4('clip.mp4'))
            ->toMediaCollection(Video::VIDEO_COLLECTION);

        return $video;
    }

    /**
     * Fichier MP4 minimal (boîte « ftyp ») : reconnu comme video/mp4 par la détection MIME.
     */
    private static function fakeMp4(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, "\x00\x00\x00\x18ftypmp42\x00\x00\x00\x00mp42isom\x00\x00\x00\x08free")->mimeType('video/mp4');
    }
}
