<?php

namespace App\Models;

use Database\Factories\VideoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Vidéo de tissu hébergée sur le site : lue sans le son, en boucle, sur la page Vidéos.
 */
#[Fillable(['title', 'product_id', 'position', 'is_active'])]
class Video extends Model implements HasMedia
{
    /** @use HasFactory<VideoFactory> */
    use HasFactory, InteractsWithMedia;

    public const string VIDEO_COLLECTION = 'video';

    public const string POSTER_COLLECTION = 'poster';

    /**
     * Formats lus par tous les navigateurs (le .mov HEVC de l'iPhone ne l'est pas par Chrome).
     *
     * @var list<string>
     */
    public const array ACCEPTED_VIDEO_TYPES = ['video/mp4', 'video/webm'];

    public const int MAX_VIDEO_SIZE_KB = 40 * 1024;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'position' => 0,
        'is_active' => true,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function videoFile(): ?Media
    {
        return $this->getFirstMedia(self::VIDEO_COLLECTION);
    }

    /**
     * Aperçu WebP, ou l'original tant que la conversion n'est pas prête ; null sans aperçu.
     */
    public function posterUrl(): ?string
    {
        $poster = $this->getFirstMedia(self::POSTER_COLLECTION);

        if ($poster === null) {
            return null;
        }

        return $poster->hasGeneratedConversion('poster') ? $poster->getUrl('poster') : $poster->getUrl();
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderBy('position')->orderByDesc('id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(self::VIDEO_COLLECTION)
            ->singleFile()
            ->acceptsMimeTypes(self::ACCEPTED_VIDEO_TYPES);

        $this->addMediaCollection(self::POSTER_COLLECTION)
            ->singleFile()
            ->acceptsMimeTypes(Product::ACCEPTED_IMAGE_TYPES);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('poster')
            ->performOnCollections(self::POSTER_COLLECTION)
            ->fit(Fit::Crop, 720, 1280)
            ->format('webp')
            ->quality(78);
    }
}
