@props(['activeClass' => 'text-ink dark:text-white', 'withHome' => false, 'variant' => 'inline'])

@php
    $links = collect(array_merge(
        $withHome ? ['home' => 'Accueil'] : [],
        [
            'catalogue.index' => 'Collections',
            'about' => 'La Maison',
            'videos' => 'Vidéos',
            'delivery' => 'Livraison',
            'contact' => 'Contact',
        ],
    ))->filter(fn ($label, $route) => Route::has($route));

    // « catalogue.* » couvre aussi les pages catégorie ; une fiche produit relève des collections.
    $isActive = fn (string $route): bool => $route === 'home'
        ? request()->routeIs('home')
        : request()->routeIs($route === 'catalogue.index' ? ['catalogue.*', 'products.*'] : $route);
@endphp

@if ($variant === 'mobile')
    {{-- Menu mobile : une ligne par page, toute la ligne est cliquable, page courante marquée en rouge. --}}
    <ul class="divide-y divide-neutral-200 border-y border-neutral-200 dark:divide-neutral-800 dark:border-neutral-800">
        @foreach ($links as $route => $label)
            @php($active = $isActive($route))
            <li>
                <a
                    href="{{ route($route) }}"
                    @class([
                        'group/link flex items-center gap-4 py-4 transition duration-300',
                        'text-ink dark:text-white' => $active,
                        'text-neutral-500 hover:text-ink dark:text-neutral-400 dark:hover:text-white' => ! $active,
                    ])
                    @if ($active) aria-current="page" @endif
                >
                    <span @class(['w-6 text-[0.62rem] font-medium tracking-[0.2em] tabular-nums', 'text-brand-dark dark:text-brand' => $active, 'text-neutral-400 dark:text-neutral-500' => ! $active]) aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="display-title flex-1 text-[1.45rem] leading-none">{{ $label }}</span>
                    @if ($active)
                        <span class="h-px w-6 bg-brand" aria-hidden="true"></span>
                    @else
                        <x-heroicon-o-arrow-long-right class="size-5 -translate-x-1 opacity-50 transition duration-300 group-hover/link:translate-x-0 group-hover/link:opacity-100" aria-hidden="true" />
                    @endif
                </a>
            </li>
        @endforeach
    </ul>
@else
@foreach ($links as $route => $label)
    <a
        href="{{ route($route) }}"
        @class([$attributes->get('class'), $activeClass => $isActive($route)])
        @if ($isActive($route)) aria-current="page" @endif
    >{{ $label }}</a>
@endforeach
@endif
