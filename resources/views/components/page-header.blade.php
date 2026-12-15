@props(['title', 'intro' => null, 'eyebrow' => null, 'breadcrumb' => null])

{{--
    Bandeau de titre des pages intérieures : fond texturé de la couverture (comme l'accueil, sable ou noir
    selon le thème), filet rouge. $breadcrumb : items du fil d'Ariane, ou null pour « Accueil / titre ».
--}}
<header {{ $attributes->class('page-banner relative isolate mb-12 overflow-hidden bg-sable text-ink sm:mb-16 dark:bg-ink dark:text-white') }}>
    <x-site.cover-image class="page-banner-image" priority />

    <div class="mx-auto flex max-w-3xl flex-col items-center gap-5 px-6 pt-10 pb-12 text-center sm:gap-6 sm:pt-16 sm:pb-20">
        <x-breadcrumb
            :items="$breadcrumb ?? [['label' => 'Accueil', 'url' => route('home')], ['label' => $title, 'url' => null]]"
            class="justify-center !text-ink/65 [&_[aria-current]]:!text-ink [&_a:hover]:!text-ink dark:!text-white/55 dark:[&_[aria-current]]:!text-white dark:[&_a:hover]:!text-white"
        />
        @if ($eyebrow)
            <p class="eyebrow !text-ink/65 dark:!text-white/60">{{ $eyebrow }}</p>
        @endif
        <h1 class="display-title display-lg">{{ $title }}</h1>
        <span class="h-0.5 w-10 bg-brand" aria-hidden="true"></span>
        @if ($intro)
            <p class="max-w-xl text-base leading-relaxed whitespace-pre-line text-ink/75 sm:text-lg dark:text-white/75">@fr($intro)</p>
        @endif
        {{ $slot }}
    </div>
</header>
