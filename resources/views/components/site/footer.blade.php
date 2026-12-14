@props(['shop' => [], 'phones' => []])

@php
    $socials = array_filter((array) ($shop['social_links'] ?? []));
    $socialLabels = ['tiktok' => 'TikTok', 'facebook' => 'Facebook', 'instagram' => 'Instagram'];
@endphp

<footer class="bg-ink text-neutral-400">
    <div class="mx-auto max-w-[90rem] px-6 pt-20 pb-28 sm:px-8 sm:pb-16">
        <div class="flex flex-col items-center gap-6 text-center" data-reveal>
            <img src="{{ asset('images/logo/daou-logo-vertical-negatif.svg') }}" alt="Daou Textile" class="h-28 w-auto" width="200" height="200" loading="lazy">
            <p class="display-title max-w-md text-xl text-white sm:text-2xl">La meilleure qualité est au rendez-vous</p>
            <span class="h-px w-10 bg-brand" aria-hidden="true"></span>
        </div>

        <div class="mt-16 grid gap-12 border-t border-neutral-800 pt-12 text-sm sm:grid-cols-3">
            <div class="space-y-3">
                <h2 class="eyebrow text-neutral-400">La boutique</h2>
                @if (! empty($shop['address']))
                    <p class="leading-relaxed">@fr($shop['address'])</p>
                @endif
                @if (! empty($shop['opening_hours']))
                    <p class="whitespace-pre-line">@fr($shop['opening_hours'])</p>
                @endif
            </div>

            <div class="space-y-3">
                <h2 class="eyebrow text-neutral-400">Nous joindre</h2>
                @foreach ($phones as $phone)
                    <a href="tel:{{ \App\Support\PhoneNumber::normalize($phone) }}" class="block transition hover:text-white">{{ $phone }}</a>
                @endforeach
                @if (! empty($shop['email']))
                    <a href="mailto:{{ $shop['email'] }}" class="block transition hover:text-white">{{ $shop['email'] }}</a>
                @endif
                <ul class="flex flex-wrap gap-x-6 gap-y-2 pt-2">
                    @foreach ($socials as $network => $url)
                        <li><a href="{{ $url }}" target="_blank" rel="noopener" class="transition hover:text-white">{{ $socialLabels[$network] ?? ucfirst($network) }}</a></li>
                    @endforeach
                </ul>
            </div>

            <nav class="space-y-3" aria-label="Liens du pied de page">
                <h2 class="eyebrow text-neutral-400">Navigation</h2>
                <div class="flex flex-col gap-2">
                    <x-site.nav-links class="w-fit transition hover:text-white" active-class="text-white" />
                </div>
            </nav>
        </div>

        <div class="mt-16 flex flex-col gap-2 border-t border-neutral-800 pt-6 text-[0.7rem] tracking-[0.15em] text-neutral-400 uppercase sm:flex-row sm:justify-between">
            <p>© {{ now()->year }} Daou Textile · Bamako, Mali</p>
            @if (Route::has('legal'))
                <a href="{{ route('legal') }}" class="transition hover:text-white">Mentions légales</a>
            @endif
        </div>
    </div>
</footer>
