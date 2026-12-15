@php
    $whatsappUrl = app(\App\Support\WhatsappLink::class)->general();
@endphp

<x-layouts.app title="Page introuvable" :overlay-header="true">
    {{-- Plein écran sur la couverture texturée (sable ou noire selon le thème), comme l'accueil --}}
    <section class="relative isolate -mt-16 flex min-h-[100svh] items-center justify-center overflow-hidden bg-sable px-6 pt-16 text-ink sm:-mt-20 dark:bg-ink dark:text-white">
        <x-site.cover-image />

        <div class="flex max-w-xl flex-col items-center gap-7 py-24 text-center">
            <picture>
                <source srcset="{{ asset('images/logo/daou-monogramme-negatif.svg') }}" media="(prefers-color-scheme: dark)" data-dark-source>
                <img src="{{ asset('images/logo/daou-monogramme-couleur.svg') }}" alt="" class="hero-logo size-20 sm:size-24" width="200" height="200">
            </picture>
            <p class="eyebrow !text-ink/65 dark:!text-white/60">Erreur 404</p>
            <h1 class="display-title display-lg">Page introuvable</h1>
            <span class="h-0.5 w-10 bg-brand" aria-hidden="true"></span>
            <p class="leading-relaxed text-ink/75 dark:text-white/75">Ce tissu n'est peut-être plus en ligne. Parcourez les collections ou écrivez-nous sur WhatsApp&nbsp;: nous avons souvent des arrivages pas encore photographiés.</p>
            <div class="mt-2 flex w-full flex-col items-center gap-4 sm:w-auto sm:flex-row">
                <a href="{{ route('catalogue.index') }}" class="btn-outline w-full sm:w-auto">Voir les collections</a>
                @if ($whatsappUrl)
                    <a href="{{ route('whatsapp.order', ['source' => 'home_page']) }}" rel="nofollow" class="link-luxe text-ink dark:text-white">
                        <x-site.whatsapp-icon class="size-4" /> Écrire sur WhatsApp
                    </a>
                @endif
            </div>
        </div>
    </section>
</x-layouts.app>
