@php
    $whatsappUrl = app(\App\Support\WhatsappLink::class)->general();
@endphp

<x-layouts.app title="Page introuvable" :overlay-header="true">
    {{-- Plein écran sur la couverture texturée, comme l'accueil --}}
    <section class="relative isolate -mt-16 flex min-h-[100svh] items-center justify-center overflow-hidden bg-ink px-6 pt-16 text-white sm:-mt-20">
        <picture>
            <source type="image/webp" media="(max-width: 1023px)" srcset="{{ asset('images/cover/daou-cover-fond-1080.webp') }}">
            <source type="image/webp" srcset="{{ asset('images/cover/daou-cover-fond-1920x1080.webp') }}">
            <img src="{{ asset('images/cover/daou-cover-fond-1920x1080.jpg') }}" alt="" width="1920" height="1080" class="absolute inset-0 -z-10 size-full object-cover">
        </picture>

        <div class="flex max-w-xl flex-col items-center gap-7 py-24 text-center">
            <img src="{{ asset('images/logo/daou-monogramme-negatif.svg') }}" alt="" class="hero-logo size-20 sm:size-24" width="200" height="200">
            <p class="eyebrow !text-white/60">Erreur 404</p>
            <h1 class="display-title text-4xl sm:text-5xl">Page introuvable</h1>
            <span class="h-0.5 w-10 bg-brand" aria-hidden="true"></span>
            <p class="leading-relaxed text-white/75">Ce tissu n'est peut-être plus en ligne. Parcourez les collections ou écrivez-nous sur WhatsApp&nbsp;: nous avons souvent des arrivages pas encore photographiés.</p>
            <div class="mt-2 flex w-full flex-col items-center gap-4 sm:w-auto sm:flex-row">
                <a href="{{ route('catalogue.index') }}" class="btn-light w-full sm:w-auto">Voir les collections</a>
                @if ($whatsappUrl)
                    <a href="{{ route('whatsapp.order', ['source' => 'home_page']) }}" rel="nofollow" class="link-luxe text-white">
                        <x-site.whatsapp-icon class="size-4" /> Écrire sur WhatsApp
                    </a>
                @endif
            </div>
        </div>
    </section>
</x-layouts.app>
