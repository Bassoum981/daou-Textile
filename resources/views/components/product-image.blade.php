@props([
    'media' => null,
    'alt' => '',
    'sizes' => '(min-width: 1024px) 25vw, (min-width: 640px) 33vw, 50vw',
    'eager' => false,
])

@php
    /** @var \Spatie\MediaLibrary\MediaCollections\Models\Media|null $media */
    $widths = ['thumb' => 400, 'card' => 600, 'medium' => 800];
    $generated = $media ? collect($widths)->filter(fn ($width, $conversion) => $media->hasGeneratedConversion($conversion)) : collect();
    // Tant que les conversions WebP ne sont pas prêtes (file d'attente), on sert l'original.
    $src = $media ? ($generated->isNotEmpty() ? $media->getUrl($generated->keys()->first()) : $media->getUrl()) : null;
    $srcset = $generated->map(fn ($width, $conversion) => $media->getUrl($conversion)." {$width}w")->implode(', ');
@endphp

<div {{ $attributes->class(['relative aspect-[4/5] overflow-hidden bg-mist dark:bg-neutral-900']) }}>
    @if ($src)
        <img
            src="{{ $src }}"
            @if ($srcset) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif
            alt="{{ $alt }}"
            width="800"
            height="1000"
            loading="{{ $eager ? 'eager' : 'lazy' }}"
            @if ($eager) fetchpriority="high" @endif
            decoding="async"
            class="photo-zoom size-full object-cover"
        >
    @else
        <div class="flex size-full items-center justify-center">
            <img src="{{ asset('images/logo/daou-monogramme-noir.svg') }}" alt="" class="size-14 opacity-10 dark:invert" loading="lazy">
        </div>
    @endif
</div>
