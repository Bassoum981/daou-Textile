@props(['shop' => [], 'frameBackdrop' => 'bg-paper dark:bg-ink', 'sizes' => '(min-width: 1024px) 40vw, 100vw', 'eager' => false])

@php
    $name = trim((string) ($shop['founder_name'] ?? ''));
    $role = trim((string) ($shop['founder_title'] ?? '')) ?: 'Fondateur';
@endphp

<figure {{ $attributes->class('group') }}>
    <x-site.floral-frame :backdrop="$frameBackdrop">
        <div class="overflow-hidden bg-mist dark:bg-neutral-900">
            <img
                src="{{ asset('images/maison/promoteur.webp') }}"
                srcset="{{ asset('images/maison/promoteur-400.webp') }} 400w, {{ asset('images/maison/promoteur.webp') }} 704w"
                sizes="{{ $sizes }}"
                alt="{{ $name !== '' ? $name.', '.mb_strtolower($role).' de Daou Textile' : 'Le '.mb_strtolower($role).' de Daou Textile' }}, dans sa boutique du Grand Marché de Bamako"
                width="704"
                height="880"
                loading="{{ $eager ? 'eager' : 'lazy' }}"
                decoding="async"
                class="photo-zoom aspect-[4/5] w-full object-cover"
            >
        </div>
    </x-site.floral-frame>
    <figcaption class="mt-6 flex flex-col items-center gap-1 text-center">
        @if ($name !== '')
            <span class="font-display text-base font-semibold tracking-[0.04em]">{{ $name }}</span>
        @endif
        <span class="text-[0.65rem] tracking-[0.25em] text-muted uppercase dark:text-neutral-400">{{ $role }} · Daou Textile</span>
    </figcaption>
</figure>
