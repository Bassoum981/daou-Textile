@props(['title', 'intro' => null, 'eyebrow' => null, 'breadcrumb' => null])

{{-- En-tête éditorial centré. $breadcrumb : items du fil d'Ariane, ou null pour « Accueil / titre ». --}}
<header {{ $attributes->class('mx-auto flex max-w-3xl flex-col items-center gap-6 px-6 pt-12 pb-14 text-center sm:pt-20 sm:pb-20') }}>
    <x-breadcrumb :items="$breadcrumb ?? [['label' => 'Accueil', 'url' => route('home')], ['label' => $title, 'url' => null]]" class="justify-center" />
    @if ($eyebrow)
        <p class="eyebrow">{{ $eyebrow }}</p>
    @endif
    <h1 class="display-title text-4xl sm:text-5xl lg:text-6xl">{{ $title }}</h1>
    <span class="h-px w-10 bg-brand" aria-hidden="true"></span>
    @if ($intro)
        <p class="max-w-xl text-base leading-relaxed whitespace-pre-line text-neutral-600 sm:text-lg dark:text-neutral-300">@fr($intro)</p>
    @endif
    {{ $slot }}
</header>
