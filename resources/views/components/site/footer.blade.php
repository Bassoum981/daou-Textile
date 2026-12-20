@props(['shop' => [], 'phones' => [], 'whatsappUrl' => null])

@php
    $socials = array_filter((array) ($shop['social_links'] ?? []));
    $socialLabels = ['tiktok' => 'TikTok', 'facebook' => 'Facebook', 'instagram' => 'Instagram'];
    $creditName = config('shop.credit.name');
    $creditUrl = config('shop.credit.url');
@endphp

{{-- Pied de page compact : signature, contacts sur une ligne, adresse, puis mentions et crédit. La navigation reste dans l'en-tête. --}}
<footer class="border-t border-line bg-mist text-muted dark:border-transparent dark:bg-ink dark:text-neutral-400">
    <div class="mx-auto flex max-w-[90rem] flex-col items-center gap-10 px-6 pt-16 pb-28 text-center sm:px-8 sm:pt-20 sm:pb-12">
        <div class="flex flex-col items-center gap-5" data-reveal>
            <x-site.logo variant="vertical" height="h-20 sm:h-24" />
            <p class="display-title display-sm text-ink dark:text-white">La meilleure qualité est au rendez-vous</p>
        </div>

        <div class="flex flex-col items-center gap-6" data-reveal style="--reveal-delay: 120ms">
            <ul class="flex flex-wrap items-center justify-center gap-x-8 gap-y-4 text-sm">
                @if ($whatsappUrl)
                    <li>
                        <a href="{{ route('whatsapp.order', ['source' => 'footer']) }}" rel="nofollow" class="flex items-center gap-2 text-ink transition hover:text-brand-dark dark:text-white dark:hover:text-brand">
                            <x-site.whatsapp-icon class="size-4" /> WhatsApp
                        </a>
                    </li>
                @endif
                @foreach ($phones as $phone)
                    <li>
                        <a href="tel:{{ \App\Support\PhoneNumber::normalize($phone) }}" class="flex items-center gap-2 tabular-nums transition hover:text-ink dark:hover:text-white">
                            <x-heroicon-o-phone class="size-4 text-brand" aria-hidden="true" /> {{ $phone }}
                        </a>
                    </li>
                @endforeach
            </ul>

            @if (! empty($shop['address']))
                <p class="max-w-md text-sm leading-relaxed">
                    <x-heroicon-o-map-pin class="mr-1 inline size-4 -translate-y-px align-middle text-brand" aria-hidden="true" />@fr($shop['address'])
                </p>
            @endif

            @if ($socials)
                <ul class="flex items-center gap-3" aria-label="Réseaux sociaux">
                    @foreach ($socials as $network => $url)
                        <li>
                            <a href="{{ $url }}" target="_blank" rel="noopener" class="flex size-10 items-center justify-center rounded-full border border-line-strong transition duration-500 hover:border-brand hover:text-ink dark:border-neutral-700 dark:hover:text-white" aria-label="{{ $socialLabels[$network] ?? ucfirst($network) }}">
                                <x-site.social-icon :network="$network" class="size-4" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="flex w-full flex-col items-center gap-3 border-t border-line pt-6 caps-sm text-muted sm:flex-row dark:border-neutral-800 dark:text-neutral-400 sm:justify-between">
            <p>© {{ now()->year }} Daou Textile · Bamako</p>
            @if (Route::has('legal'))
                <a href="{{ route('legal') }}" class="transition hover:text-ink dark:hover:text-white">Mentions légales</a>
            @endif
            @if ($creditName)
                <p>
                    Site réalisé par
                    @if ($creditUrl)
                        <a href="{{ $creditUrl }}" target="_blank" rel="noopener" class="text-ink underline decoration-line-strong underline-offset-4 transition hover:decoration-brand dark:text-neutral-300 dark:decoration-neutral-600 dark:hover:text-white">{{ $creditName }}</a>
                    @else
                        <span class="text-ink dark:text-neutral-300">{{ $creditName }}</span>
                    @endif
                </p>
            @endif
        </div>
    </div>
</footer>
