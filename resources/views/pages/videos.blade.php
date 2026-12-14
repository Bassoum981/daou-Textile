@php
    $tiktokUrl = $shop['social_links']['tiktok'] ?? null;
@endphp

<x-layouts.app title="Vidéos" description="Les tissus Daou Textile en vidéo : bazin riche, coton, brodés. Couleurs et finitions de chaque arrivage.">
    <x-page-header title="Nos tissus en vidéo" eyebrow="En mouvement" intro="Couleurs, reflets, finitions : chaque arrivage est présenté en vidéo." />

    <div class="mx-auto max-w-[90rem] px-6 pb-24 sm:px-8 sm:pb-36">
        @if ($videos->isNotEmpty())
            <ul class="grid grid-cols-1 gap-x-10 gap-y-16 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($videos as $video)
                    @php($poster = $video->posterUrl())
                    <li class="mx-auto w-full max-w-xs" data-reveal style="--reveal-delay: {{ ($loop->index % 3) * 120 }}ms">
                        <x-site.floral-frame>
                            <div class="relative aspect-[9/16] overflow-hidden bg-ink">
                                {{-- muted + playsinline : seule lecture automatique permise par les navigateurs mobiles --}}
                                <video
                                    class="absolute inset-0 size-full object-cover"
                                    src="{{ $video->videoFile()->getUrl() }}{{ $poster ? '' : '#t=0.1' }}"
                                    @if ($poster) poster="{{ $poster }}" @endif
                                    preload="{{ $poster ? 'none' : 'metadata' }}"
                                    muted
                                    loop
                                    playsinline
                                    controls
                                    controlslist="nodownload noplaybackrate"
                                    disablepictureinpicture
                                    aria-label="{{ $video->title }}"
                                    data-autoplay-video
                                ></video>
                            </div>
                        </x-site.floral-frame>
                        <div class="mt-6 flex flex-col items-center gap-1.5 text-center">
                            <h2 class="font-display text-lg font-semibold tracking-[0.04em]">{{ $video->title }}</h2>
                            @if ($video->product?->isPubliclyVisible())
                                <a href="{{ route('products.show', $video->product->slug) }}" class="link-luxe">Voir ce tissu</a>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-center text-neutral-600 dark:text-neutral-400">Les vidéos arrivent très bientôt. En attendant, retrouvez-nous sur TikTok.</p>
        @endif

        @if ($tiktokUrl)
            <div class="mt-20 flex flex-col items-center gap-6 text-center" data-reveal>
                <span class="h-px w-10 bg-brand" aria-hidden="true"></span>
                <p class="max-w-md leading-relaxed text-neutral-600 dark:text-neutral-300">Toutes nos vidéos et les nouveaux arrivages sont sur TikTok.</p>
                <a href="{{ $tiktokUrl }}" target="_blank" rel="noopener" class="btn-solid">Suivre Daou Textile sur TikTok</a>
            </div>
        @endif
    </div>
</x-layouts.app>
