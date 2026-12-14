<?php

namespace App\Models;

use App\Enums\ProductStatus;
use App\Enums\ProductUnit;
use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

#[Fillable([
    'category_id', 'name', 'slug', 'description', 'price', 'unit',
    'sizes', 'colors', 'status', 'is_featured', 'archived_at',
])]
class Product extends Model implements HasMedia
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory, HasUniqueSlug, InteractsWithMedia;

    public const string IMAGES_COLLECTION = 'images';

    public const string REFERENCE_PREFIX = 'DT-';

    /**
     * Types MIME acceptés à l'envoi (GD ne lit pas le HEIC des iPhone).
     *
     * @var list<string>
     */
    public const array ACCEPTED_IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'unit' => 'meter',
        'status' => 'available',
        'is_featured' => false,
        'views_count' => 0,
    ];

    protected static function booted(): void
    {
        static::created(function (self $product): void {
            if (blank($product->reference)) {
                $product->reference = self::REFERENCE_PREFIX.str_pad((string) $product->getKey(), 4, '0', STR_PAD_LEFT);
                $product->saveQuietly();
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'unit' => ProductUnit::class,
            'status' => ProductStatus::class,
            'sizes' => 'array',
            'colors' => 'array',
            'is_featured' => 'boolean',
            'views_count' => 'integer',
            'archived_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return HasMany<WhatsappClick, $this>
     */
    public function whatsappClicks(): HasMany
    {
        return $this->hasMany(WhatsappClick::class);
    }

    public function isPriceOnRequest(): bool
    {
        return $this->price === null;
    }

    /**
     * Prix lisible : « 7 000 F CFA / mètre » ou « Prix sur demande ».
     */
    public function formattedPrice(): string
    {
        if ($this->isPriceOnRequest()) {
            return 'Prix sur demande';
        }

        return number_format($this->price, 0, ',', "\u{202F}").' F CFA / '.$this->unit->perUnitLabel();
    }

    public function isAvailable(): bool
    {
        return $this->status === ProductStatus::Available;
    }

    public function isArchived(): bool
    {
        return $this->archived_at !== null;
    }

    /**
     * Même règle que le scope visible() : non archivé et catégorie active.
     */
    public function isPubliclyVisible(): bool
    {
        return ! $this->isArchived() && (bool) $this->category?->is_active;
    }

    public function coverImage(): ?Media
    {
        return $this->getFirstMedia(self::IMAGES_COLLECTION);
    }

    /**
     * Produits visibles sur le site public : non archivés et dans une catégorie active.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function visible(Builder $query): void
    {
        $query->whereNull('archived_at')
            ->whereHas('category', fn (Builder $category) => $category->where('is_active', true));
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function featured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function available(Builder $query): void
    {
        $query->where('status', ProductStatus::Available);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(self::IMAGES_COLLECTION)
            ->acceptsMimeTypes(self::ACCEPTED_IMAGE_TYPES);
    }

    /**
     * Conversions WebP au ratio 4:5 identique pour tout le catalogue ; « large » garde le ratio d'origine pour le zoom.
     */
    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->fit(Fit::Crop, 400, 500)
            ->format('webp')
            ->quality(75);

        $this->addMediaConversion('card')
            ->fit(Fit::Crop, 600, 750)
            ->format('webp')
            ->quality(78);

        $this->addMediaConversion('medium')
            ->fit(Fit::Crop, 800, 1000)
            ->format('webp')
            ->quality(80);

        $this->addMediaConversion('large')
            ->fit(Fit::Max, 1600, 2000)
            ->format('webp')
            ->quality(82);
    }
}
