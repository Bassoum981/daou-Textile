@props(['phones' => [], 'whatsappUrl' => null, 'overlay' => false, 'socials' => []])

@php($socialLabels = ['tiktok' => 'TikTok', 'facebook' => 'Facebook', 'instagram' => 'Instagram'])

{{-- Pas de backdrop-filter ici : il confinerait le menu mobile « fixed » à la hauteur de l'en-tête. --}}
{{-- overlay : transparent sur la photo d'ouverture, blanc dès qu'on défile (resources/js/app.js). --}}
<header class="site-header sticky top-0 z-40 border-b border-neutral-200/70 bg-white transition-colors duration-700 dark:border-neutral-800 dark:bg-ink" @if ($overlay) data-overlay @endif>
    {{-- Barre de progression de lecture : se remplit en rouge au fil du défilement (resources/js/app.js) --}}
    <div class="pointer-events-none absolute inset-x-0 -bottom-px z-10 h-0.5 origin-left bg-brand will-change-transform" style="transform: scaleX(0)" data-scroll-progress aria-hidden="true"></div>
    <div class="mx-auto flex h-16 max-w-[90rem] items-center justify-between gap-6 px-4 sm:h-20 sm:px-8 lg:grid lg:grid-cols-[1fr_auto_1fr]">
        {{-- Gauche : logo (signature, non cliquable : le retour à l'accueil passe par le lien « Accueil ») --}}
        <div class="flex items-center">
            <span class="logo-default"><x-site.logo variant="monogramme" height="h-10 sm:h-12" /></span>
            @if ($overlay)
                <img src="{{ asset('images/logo/daou-monogramme-negatif.svg') }}" alt="Daou Textile" class="logo-overlay hidden h-10 w-auto sm:h-12" width="200" height="200">
            @endif
        </div>

        {{-- Centre : navigation desktop --}}
        <nav class="hidden items-center gap-6 lg:flex xl:gap-8" aria-label="Navigation principale">
            {{-- Trait rouge sous l'onglet ouvert ; il se dessine aussi au survol des autres --}}
            <x-site.nav-links with-home active-class="!text-ink dark:!text-white after:!scale-x-100" class="relative py-2 text-[0.7rem] font-medium tracking-[0.22em] text-neutral-500 uppercase transition duration-500 after:absolute after:inset-x-0 after:bottom-0 after:h-0.5 after:origin-left after:scale-x-0 after:bg-brand after:transition-transform after:duration-500 after:ease-(--ease-luxe) hover:text-ink hover:after:scale-x-100 dark:text-neutral-400 dark:hover:text-white" />
        </nav>

        {{-- Droite : téléphone, commande et menu mobile (sans JavaScript) --}}
        <div class="flex items-center justify-end gap-2 sm:gap-6">
            @if ($phones)
                <a href="tel:{{ \App\Support\PhoneNumber::normalize($phones[0]) }}" class="hidden text-[0.7rem] font-medium tracking-[0.18em] text-neutral-500 transition hover:text-ink xl:inline dark:text-neutral-400 dark:hover:text-white">
                    {{ $phones[0] }}
                </a>
            @endif
            @if ($whatsappUrl)
                <a href="{{ route('whatsapp.order', ['source' => 'home_page']) }}" rel="nofollow" class="link-luxe hidden sm:inline-flex">Commander</a>
            @endif

            <details class="mobile-menu group lg:hidden">
                <summary class="relative z-50 -mr-2 flex size-11 cursor-pointer list-none items-center justify-center group-open:text-ink dark:group-open:text-white [&::-webkit-details-marker]:hidden" aria-label="Ouvrir ou fermer le menu">
                    <span class="flex w-6 flex-col gap-[7px]" aria-hidden="true">
                        <span class="h-px w-full bg-current transition duration-500 group-open:translate-y-1 group-open:rotate-45"></span>
                        <span class="h-px w-full bg-current transition duration-500 group-open:-translate-y-1 group-open:-rotate-45"></span>
                    </span>
                </summary>

                <div class="mobile-menu-panel fixed inset-0 z-40 flex flex-col overflow-y-auto overscroll-contain bg-paper text-ink dark:bg-ink dark:text-white">
                    {{-- Même hauteur que l'en-tête : le logo reste en place, la croix se superpose à droite --}}
                    <div class="flex h-16 shrink-0 items-center px-4 sm:h-20 sm:px-8">
                        <x-site.logo variant="monogramme" height="h-10 sm:h-12" />
                    </div>

                    <nav class="px-6 pt-8 sm:px-8" aria-label="Navigation mobile">
                        <p class="eyebrow eyebrow-rule mb-4">Menu</p>
                        <x-site.nav-links with-home variant="mobile" />
                    </nav>

                    <div class="mt-auto space-y-6 px-6 pt-10 pb-8 sm:px-8">
                        @if ($phones)
                            <div class="space-y-2">
                                <p class="eyebrow">Nous joindre</p>
                                @foreach ($phones as $phone)
                                    <a href="tel:{{ \App\Support\PhoneNumber::normalize($phone) }}" class="flex items-center gap-3 py-1 text-sm tracking-wide">
                                        <x-heroicon-o-phone class="size-4 text-brand" aria-hidden="true" />
                                        {{ $phone }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                        @if ($whatsappUrl)
                            <a href="{{ route('whatsapp.order', ['source' => 'home_page']) }}" rel="nofollow" class="btn-solid w-full">Commander sur WhatsApp</a>
                        @endif
                        @if ($socials)
                            <ul class="flex justify-center gap-6 text-[0.65rem] font-medium tracking-[0.2em] text-muted uppercase dark:text-neutral-400">
                                @foreach ($socials as $network => $url)
                                    <li><a href="{{ $url }}" target="_blank" rel="noopener" class="transition hover:text-ink dark:hover:text-white">{{ $socialLabels[$network] ?? ucfirst($network) }}</a></li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </details>
        </div>
    </div>
</header>
