<x-layouts.app title="Livraison" description="Livraison Daou Textile : Bamako, régions du Mali, Burkina Faso et international. Délais et tarifs indicatifs, frais à la charge du client.">
    <x-page-header title="Livraison" eyebrow="Service" :intro="$shop['delivery_text'] ?? null" />

    <div class="mx-auto max-w-4xl px-6 pb-24 sm:px-8 sm:pb-36">
        @if ($zones)
            {{-- Mobile : une fiche par zone --}}
            <ul class="divide-y divide-neutral-200 border-y border-ink sm:hidden dark:divide-neutral-800 dark:border-white" data-reveal>
                @foreach ($zones as $zone)
                    <li class="space-y-3 py-6">
                        <p class="display-title text-lg">@fr($zone['zone'])</p>
                        <dl class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <dt class="field-label">Délai</dt>
                                <dd class="mt-1 text-neutral-700 dark:text-neutral-300">@fr($zone['delay'] ?? '—')</dd>
                            </div>
                            <div>
                                <dt class="field-label">Tarif indicatif</dt>
                                <dd class="mt-1 text-neutral-700 dark:text-neutral-300">@fr($zone['price'] ?? '—')</dd>
                            </div>
                        </dl>
                    </li>
                @endforeach
            </ul>

            <table class="hidden w-full text-left sm:table" data-reveal>
                <caption class="sr-only">Zones, délais et tarifs de livraison</caption>
                <thead class="text-[0.65rem] tracking-[0.22em] text-muted uppercase dark:text-neutral-400">
                    <tr class="border-b border-ink dark:border-white">
                        <th scope="col" class="py-4 pr-4 font-medium">Zone</th>
                        <th scope="col" class="py-4 pr-4 font-medium">Délai</th>
                        <th scope="col" class="py-4 font-medium">Tarif indicatif</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-800">
                    @foreach ($zones as $zone)
                        <tr>
                            <th scope="row" class="py-6 pr-4 font-display text-base font-semibold tracking-[0.03em] sm:text-lg">@fr($zone['zone'])</th>
                            <td class="py-6 pr-4 text-sm text-neutral-700 dark:text-neutral-300">@fr($zone['delay'] ?? '—')</td>
                            <td class="py-6 text-sm text-neutral-700 dark:text-neutral-300">@fr($zone['price'] ?? '—')</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <div class="mt-20 flex flex-col items-center gap-6 text-center" data-reveal>
            <span class="h-px w-10 bg-brand" aria-hidden="true"></span>
            <p class="max-w-md leading-relaxed text-neutral-600 dark:text-neutral-300">Le tarif exact dépend du poids et de la destination&nbsp;: nous le confirmons avec votre commande.</p>
            @if ($whatsappUrl)
                <a href="{{ route('whatsapp.order', ['source' => 'home_page']) }}" rel="nofollow" class="btn-solid">Demander un tarif</a>
            @endif
        </div>
    </div>
</x-layouts.app>
