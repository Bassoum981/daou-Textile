{{--
    Bouton clair / sombre (logique dans components/site/theme-script) : lune en mode clair, soleil en mode sombre.
    Les deux icônes sont superposées : l'une tourne et s'efface pendant que l'autre arrive.
    Caché sans JavaScript : le site suit alors le réglage du système.
--}}
<button
    type="button"
    data-theme-toggle
    aria-label="Changer de thème (clair ou sombre)"
    {{ $attributes->class('group/theme hidden size-11 cursor-pointer items-center justify-center transition duration-500 hover:text-brand-dark focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand dark:hover:text-brand [.js_&]:grid') }}
>
    <x-heroicon-o-moon class="theme-icon col-start-1 row-start-1 size-5 group-hover/theme:-rotate-12 dark:scale-50 dark:rotate-90 dark:opacity-0" aria-hidden="true" />
    <x-heroicon-o-sun class="theme-icon col-start-1 row-start-1 size-5 scale-50 -rotate-90 opacity-0 dark:scale-100 dark:rotate-0 dark:opacity-100 dark:group-hover/theme:rotate-45" aria-hidden="true" />
</button>
