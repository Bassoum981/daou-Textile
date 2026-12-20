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
    {{-- Menu mobile sobre : Inter en casse normale, toute la ligne est cliquable, page courante marquée d'un trait rouge. --}}
    <ul class="flex flex-col">
        @foreach ($links as $route => $label)
            @php($active = $isActive($route))
            <li>
                <a
                    href="{{ route($route) }}"
                    @class([
                        'flex min-h-12 items-center justify-between gap-4 py-2.5 text-xl font-medium tracking-[-0.01em] transition duration-300',
                        'text-ink dark:text-white' => $active,
                        'text-neutral-600 hover:text-ink dark:text-neutral-400 dark:hover:text-white' => ! $active,
                    ])
                    @if ($active) aria-current="page" @endif
                >
                    {{ $label }}
                    @if ($active)
                        <span class="h-px w-6 bg-brand" aria-hidden="true"></span>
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
