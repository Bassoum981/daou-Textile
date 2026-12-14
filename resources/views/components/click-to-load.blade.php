@props(['src', 'title', 'label', 'aspect' => 'aspect-video', 'allow' => null])

{{--
    Contenu externe (Google Maps, TikTok) chargé seulement au clic : rien n'est téléchargé
    ni aucun cookie tiers déposé tant que le visiteur ne le demande pas (performance 3G, vie privée).
--}}
<div {{ $attributes->class([$aspect, 'relative overflow-hidden bg-mist dark:bg-neutral-900']) }} data-embed-container>
    <button
        type="button"
        class="absolute inset-0 flex flex-col items-center justify-center gap-3 p-6 text-center transition hover:bg-neutral-200/60 dark:hover:bg-neutral-800/60"
        data-embed-src="{{ $src }}"
        data-embed-title="{{ $title }}"
        @if ($allow) data-embed-allow="{{ $allow }}" @endif
    >
        {{ $slot }}
        <span class="btn-solid pointer-events-none">{{ $label }}</span>
    </button>
</div>
