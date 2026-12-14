@props(['items' => []])

{{-- $items : liste de [libellé => url|null]. Le dernier élément est la page courante. --}}
@php
    $structured = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => collect($items)->values()->map(fn ($item, $index) => array_filter([
            '@type' => 'ListItem',
            'position' => $index + 1,
            'name' => $item['label'],
            'item' => $item['url'] ?? url()->current(),
        ]))->all(),
    ];
@endphp

<nav aria-label="Fil d'Ariane" {{ $attributes->class('flex text-[0.65rem] tracking-[0.2em] text-muted uppercase dark:text-neutral-400') }}>
    <ol class="flex flex-wrap items-center justify-center gap-2">
        @foreach ($items as $item)
            <li class="flex items-center gap-2">
                @if (! $loop->first)
                    <span aria-hidden="true">/</span>
                @endif
                @if (! $loop->last && ! empty($item['url']))
                    <a href="{{ $item['url'] }}" class="transition hover:text-ink dark:hover:text-white">{{ $item['label'] }}</a>
                @else
                    <span aria-current="page" class="text-ink dark:text-white">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
<script type="application/ld+json">{!! json_encode($structured, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
