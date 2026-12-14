{{--
    Pagination du catalogue (Livewire) : Précédent · numéros · Suivant, en capitales espacées.
    Utilisée via $paginator->links('components.catalogue-pagination').
--}}
@php
    $pageName = $paginator->getPageName();
    $scrollToTop = "document.getElementById('contenu').scrollIntoView({ behavior: 'smooth' })";
    $linkClass = 'flex min-w-10 items-center justify-center py-2 text-[0.7rem] tracking-[0.2em] uppercase transition duration-500';
@endphp

<div>
    @if ($paginator->hasPages())
        <nav aria-label="Pagination" class="flex items-center justify-between gap-4 border-t border-neutral-200 pt-6 dark:border-neutral-800">
            <button
                type="button"
                wire:click="previousPage('{{ $pageName }}')"
                x-on:click="{{ $scrollToTop }}"
                @disabled($paginator->onFirstPage())
                class="{{ $linkClass }} gap-2 disabled:pointer-events-none disabled:opacity-30 hover:text-brand-dark dark:hover:text-brand"
            >
                <span aria-hidden="true">←</span> Précédent
            </button>

            <ol class="hidden items-center gap-1 sm:flex">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <li class="{{ $linkClass }} text-neutral-400">{{ $element }}</li>
                    @else
                        @foreach ($element as $page => $url)
                            <li wire:key="page-{{ $page }}">
                                @if ($page == $paginator->currentPage())
                                    <span class="{{ $linkClass }} border-b border-ink dark:border-white" aria-current="page">{{ $page }}</span>
                                @else
                                    <button type="button" wire:click="gotoPage({{ $page }}, '{{ $pageName }}')" x-on:click="{{ $scrollToTop }}" class="{{ $linkClass }} text-neutral-500 hover:text-ink dark:text-neutral-400 dark:hover:text-white" aria-label="Page {{ $page }}">{{ $page }}</button>
                                @endif
                            </li>
                        @endforeach
                    @endif
                @endforeach
            </ol>
            <p class="{{ $linkClass }} text-neutral-500 sm:hidden">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</p>

            <button
                type="button"
                wire:click="nextPage('{{ $pageName }}')"
                x-on:click="{{ $scrollToTop }}"
                @disabled(! $paginator->hasMorePages())
                class="{{ $linkClass }} gap-2 disabled:pointer-events-none disabled:opacity-30 hover:text-brand-dark dark:hover:text-brand"
            >
                Suivant <span aria-hidden="true">→</span>
            </button>
        </nav>
    @endif
</div>
