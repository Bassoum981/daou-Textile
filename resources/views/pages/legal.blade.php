<x-layouts.app title="Mentions légales" description="Mentions légales et protection des données du site Daou Textile.">
    <x-page-header title="Mentions légales" eyebrow="Informations" />

    <div class="mx-auto max-w-2xl px-6 pb-24 sm:px-8 sm:pb-36">
        <div class="space-y-14 leading-relaxed text-neutral-700 dark:text-neutral-300">
            <section class="space-y-4 border-t border-neutral-200 pt-8 dark:border-neutral-800">
                <h2 class="display-title display-sm text-ink dark:text-white">Éditeur du site</h2>
                <p class="whitespace-pre-line">{{ $shop['legal_publisher'] ?? '' ?: 'Daou Textile — '.($shop['address'] ?? 'Grand Marché de Bamako, Mali') }}</p>
            </section>

            @if (! empty($shop['legal_host']))
                <section class="space-y-4 border-t border-neutral-200 pt-8 dark:border-neutral-800">
                    <h2 class="display-title display-sm text-ink dark:text-white">Hébergeur</h2>
                    <p class="whitespace-pre-line">{{ $shop['legal_host'] }}</p>
                </section>
            @endif

            <section class="space-y-4 border-t border-neutral-200 pt-8 dark:border-neutral-800">
                <h2 class="display-title display-sm text-ink dark:text-white">Données personnelles</h2>
                <p>Le site ne demande aucun compte client et n'enregistre aucun paiement. Les commandes se font sur WhatsApp, selon les conditions de ce service.</p>
                <p>Les seules données conservées sont celles que vous envoyez avec le formulaire de contact (nom, téléphone, message). Elles servent uniquement à vous répondre et ne sont jamais transmises à des tiers. Pour les consulter ou les faire supprimer, contactez-nous.</p>
                <p>Un cookie technique de session est utilisé pour le bon fonctionnement du site. Les plans Google Maps et les vidéos TikTok ne sont chargés que si vous cliquez dessus.</p>
            </section>

            <section class="space-y-4 border-t border-neutral-200 pt-8 dark:border-neutral-800">
                <h2 class="display-title display-sm text-ink dark:text-white">Propriété intellectuelle</h2>
                <p>Le logo, les photos et les textes de ce site appartiennent à Daou Textile. Toute reproduction sans autorisation est interdite.</p>
            </section>
        </div>
    </div>
</x-layouts.app>
