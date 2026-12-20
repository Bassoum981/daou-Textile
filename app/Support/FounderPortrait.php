<?php

namespace App\Support;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;
use Spatie\Image\Enums\Fit;
use Spatie\Image\Image;

/**
 * Portrait du promoteur (accueil et page La Maison) : photo envoyée depuis les Paramètres,
 * convertie en WebP 4:5 (704 et 400 px), ou photo livrée avec le site à défaut.
 */
class FounderPortrait
{
    public const string DISK = 'public';

    public const string DIRECTORY = 'maison';

    public const int WIDTH = 704;

    public const int HEIGHT = 880;

    public const int SMALL_WIDTH = 400;

    private const int QUALITY = 80;

    /**
     * Génère les versions WebP de l'original envoyé (chemin relatif au disque public).
     */
    public function process(string $path): void
    {
        $source = $this->disk()->path($path);

        foreach ([self::WIDTH, self::SMALL_WIDTH] as $width) {
            Image::load($source)
                ->fit(Fit::Crop, $width, (int) round($width * self::HEIGHT / self::WIDTH))
                ->format('webp')
                ->quality(self::QUALITY)
                ->save($this->disk()->path($this->variantPath($path, $width)));
        }
    }

    /**
     * Supprime l'original et ses versions WebP.
     */
    public function delete(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        $this->disk()->delete([
            $path,
            $this->variantPath($path, self::WIDTH),
            $this->variantPath($path, self::SMALL_WIDTH),
        ]);
    }

    /**
     * Sources de l'image à afficher : versions WebP du portrait envoyé, sinon la photo par défaut.
     *
     * @return array{src: string, srcset: string}
     */
    public function sources(?string $path): array
    {
        if (filled($path) && $this->disk()->exists($this->variantPath($path, self::WIDTH))) {
            $large = $this->disk()->url($this->variantPath($path, self::WIDTH));
            $small = $this->disk()->url($this->variantPath($path, self::SMALL_WIDTH));
        } else {
            $large = asset('images/maison/promoteur.webp');
            $small = asset('images/maison/promoteur-400.webp');
        }

        return [
            'src' => $large,
            'srcset' => $small.' '.self::SMALL_WIDTH.'w, '.$large.' '.self::WIDTH.'w',
        ];
    }

    public function variantPath(string $path, int $width): string
    {
        $directory = pathinfo($path, PATHINFO_DIRNAME);
        $name = pathinfo($path, PATHINFO_FILENAME);

        return ($directory === '.' ? '' : $directory.'/').$name.'-'.$width.'.webp';
    }

    private function disk(): Filesystem
    {
        return Storage::disk(self::DISK);
    }
}
