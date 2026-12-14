<x-layouts.app title="Page introuvable">
    <div class="mx-auto flex min-h-[60svh] max-w-xl flex-col items-center justify-center gap-8 px-6 py-24 text-center">
        <img src="{{ asset('images/logo/daou-monogramme-couleur.svg') }}" alt="" class="size-16">
        <h1 class="display-title text-4xl">Page introuvable</h1>
        <span class="h-px w-10 bg-brand" aria-hidden="true"></span>
        <p class="leading-relaxed text-neutral-600 dark:text-neutral-300">Ce tissu n'est peut-être plus en ligne. Parcourez les collections ou écrivez-nous sur WhatsApp&nbsp;: nous avons souvent des arrivages pas encore photographiés.</p>
        <a href="{{ route('catalogue.index') }}" class="btn-solid">Voir les collections</a>
    </div>
</x-layouts.app>
