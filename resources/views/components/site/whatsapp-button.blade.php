{{-- Bouton WhatsApp flottant, présent sur toutes les pages (cahier des charges §5) : noir, discret, filet rouge au survol. --}}
<a
    href="{{ route('whatsapp.order', ['source' => 'floating_button']) }}"
    rel="nofollow"
    data-floating-whatsapp
    class="floating-whatsapp group fixed right-4 bottom-4 z-30 flex size-14 items-center justify-center rounded-full bg-ink text-white shadow-lg shadow-black/25 ring-1 ring-white/10 transition duration-500 hover:ring-2 [.order-bar-visible_&]:pointer-events-none [.order-bar-visible_&]:translate-y-4 [.order-bar-visible_&]:opacity-0 hover:ring-brand active:scale-95 active:duration-100 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand sm:right-8 sm:bottom-8 dark:bg-white dark:text-ink"
    aria-label="Écrire sur WhatsApp"
>
    <x-site.whatsapp-icon class="size-6" />
</a>
