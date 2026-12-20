@php
    $founderName = trim((string) ($shop['founder_name'] ?? ''));
    $values = [
        ['Qualité', 'Bazin riche, coton et broderies choisis pièce par pièce, au mètre ou en lot.'],
        ['Confiance', 'Prix et disponibilité confirmés avant chaque envoi. Votre commande est exécutée comme convenu.'],
        ['Partout', 'Bamako, régions du Mali, Burkina Faso et international, par moto, camion ou avion.'],
    ];
@endphp

<x-layouts.app title="La Maison" description="Daou Textile, maison de bazin riche, tissus coton, tissus brodés et prêt-à-porter au Grand Marché de Bamako. La meilleure qualité est au rendez-vous.">
    <x-page-header title="La Maison" eyebrow="Daou Textile" />

    <section class="mx-auto grid max-w-[90rem] items-start gap-14 px-6 pb-24 sm:px-8 sm:pb-36 md:grid-cols-2 lg:gap-24">
        <x-founder-portrait :shop="$shop" eager sizes="(min-width: 768px) 45vw, 100vw" class="mx-auto w-full max-w-lg" data-reveal />

        <div class="flex flex-col gap-8 md:pt-12" data-reveal style="--reveal-delay: 150ms">
            <p class="eyebrow eyebrow-rule">Notre histoire</p>
            <div class="space-y-5 text-lg leading-relaxed whitespace-pre-line text-neutral-700 dark:text-neutral-300">@fr($shop['about_text'] ?? '')</div>
            @if ($founderName !== '')
                <p class="font-display text-xl tracking-[0.04em]">{{ $founderName }}</p>
            @endif
        </div>
    </section>

    <section class="border-y border-line bg-mist text-ink dark:border-transparent dark:bg-ink dark:text-white">
        <blockquote class="mx-auto flex max-w-3xl flex-col items-center gap-8 px-6 py-24 text-center sm:py-32" data-reveal>
            <span class="h-px w-10 bg-brand" aria-hidden="true"></span>
            <p class="display-title display-lg">«&nbsp;La meilleure qualité est au rendez-vous&nbsp;»</p>
            <footer class="max-w-md text-muted dark:text-neutral-400">La confiance dans l'exécution de vos commandes est notre priorité.</footer>
        </blockquote>
    </section>

    <section class="mx-auto max-w-[90rem] px-6 py-24 sm:px-8 sm:py-32" aria-labelledby="titre-engagements">
        <h2 id="titre-engagements" class="sr-only">Nos engagements</h2>
        <ol class="grid gap-14 sm:grid-cols-3 sm:gap-10">
            @foreach ($values as [$title, $text])
                <li class="flex flex-col items-center gap-4 border-t border-line pt-8 text-center dark:border-neutral-800" data-reveal style="--reveal-delay: {{ $loop->index * 150 }}ms">
                    <span class="font-display text-sm text-brand-dark dark:text-brand">0{{ $loop->iteration }}</span>
                    <h3 class="display-title display-sm">{{ $title }}</h3>
                    <p class="max-w-xs leading-relaxed text-neutral-600 dark:text-neutral-400">{{ $text }}</p>
                </li>
            @endforeach
        </ol>

        <div class="mt-20 flex flex-col items-center justify-center gap-3 sm:flex-row" data-reveal>
            <a href="{{ route('catalogue.index') }}" class="btn-solid">Découvrir les collections</a>
            <a href="{{ route('contact') }}" class="btn-outline">Nous rendre visite</a>
        </div>
    </section>
</x-layouts.app>
