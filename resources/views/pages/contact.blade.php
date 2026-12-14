@php
    $phones = array_values(array_filter((array) ($shop['phones'] ?? [])));
    $address = $shop['address'] ?? null;
    $mapQuery = rawurlencode(($address ?? 'Grand Marché de Bamako').', Bamako, Mali');
@endphp

<x-layouts.app title="Contact et plan d'accès" description="Contacter Daou Textile : téléphone, WhatsApp, adresse au Grand Marché de Bamako (boutiques 73 et 74), horaires et plan d'accès.">
    <x-page-header title="Contact" eyebrow="La boutique" intro="Une question sur un tissu, une quantité ou une livraison ? Le plus rapide est WhatsApp. Vous pouvez aussi passer nous voir." />

    <div class="mx-auto grid max-w-[90rem] gap-20 px-6 pb-24 sm:px-8 sm:pb-36 lg:grid-cols-2 lg:gap-24">
        <div class="space-y-16">
            <section class="space-y-6" aria-labelledby="titre-coordonnees" data-reveal>
                <h2 id="titre-coordonnees" class="eyebrow eyebrow-rule">Nous joindre</h2>
                <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                    @if ($whatsappUrl)
                        <a href="{{ route('whatsapp.order', ['source' => 'home_page']) }}" rel="nofollow" class="btn-solid">
                            <x-site.whatsapp-icon class="size-5" /> Écrire sur WhatsApp
                        </a>
                    @endif
                    @foreach ($phones as $phone)
                        <a href="tel:{{ \App\Support\PhoneNumber::normalize($phone) }}" class="btn-outline">
                            <x-heroicon-o-phone class="size-4 text-brand" aria-hidden="true" /> {{ $phone }}
                        </a>
                    @endforeach
                </div>
                @if (! empty($shop['email']))
                    <p><a href="mailto:{{ $shop['email'] }}" class="link-luxe normal-case tracking-normal">{{ $shop['email'] }}</a></p>
                @endif
            </section>

            <section class="space-y-6" aria-labelledby="titre-adresse" data-reveal>
                <h2 id="titre-adresse" class="eyebrow eyebrow-rule">Nous trouver</h2>
                @if ($address)
                    <address class="font-display text-xl leading-relaxed not-italic">@fr($address)</address>
                @endif
                @if (! empty($shop['opening_hours']))
                    <div class="flex gap-4 border-l-2 border-brand bg-mist px-5 py-4 dark:bg-neutral-900">
                        <x-heroicon-o-clock class="mt-0.5 size-5 shrink-0 text-brand" aria-hidden="true" />
                        <div>
                            <p class="field-label">Horaires d'ouverture</p>
                            <p class="mt-1.5 text-sm leading-relaxed whitespace-pre-line text-neutral-700 dark:text-neutral-300">@fr($shop['opening_hours'])</p>
                        </div>
                    </div>
                @endif
                <x-click-to-load
                    :src="'https://maps.google.com/maps?q='.$mapQuery.'&z=16&output=embed'"
                    title="Plan d'accès à la boutique Daou Textile"
                    label="Afficher le plan"
                    aspect="aspect-[4/3]"
                >
                    <span class="text-sm text-neutral-600 dark:text-neutral-300">Google Maps se charge seulement si vous le demandez.</span>
                </x-click-to-load>
                <a href="https://www.google.com/maps/search/?api=1&query={{ $mapQuery }}" target="_blank" rel="noopener" class="link-luxe">Itinéraire dans Google Maps</a>
            </section>
        </div>

        <section class="space-y-6 lg:border-l lg:border-neutral-200 lg:pl-24 dark:lg:border-neutral-800" aria-labelledby="titre-formulaire" data-reveal>
            <h2 id="titre-formulaire" class="eyebrow eyebrow-rule">Nous écrire</h2>
            <p class="display-title display-sm">Laissez votre numéro, nous vous rappelons.</p>
            <livewire:contact-form />
        </section>
    </div>
</x-layouts.app>
