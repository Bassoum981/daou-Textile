<x-filament-widgets::widget>
    <div class="grid grid-cols-2 gap-3 lg:grid-cols-3">
        @foreach ($tiles as $tile)
            <a
                href="{{ $tile['url'] }}"
                @if ($tile['external'] ?? false) target="_blank" rel="noopener" @endif
                @class([
                    'relative flex min-h-28 flex-col justify-between gap-3 rounded-xl p-4 ring-1 transition active:scale-[0.98] sm:p-5',
                    'bg-primary-700 text-white ring-primary-700 hover:bg-primary-800' => $tile['primary'] ?? false,
                    'bg-white text-gray-950 ring-gray-950/10 hover:bg-gray-50 dark:bg-gray-900 dark:text-white dark:ring-white/10 dark:hover:bg-white/5' => ! ($tile['primary'] ?? false),
                ])
            >
                <x-filament::icon :icon="$tile['icon']" @class(['size-7', 'text-primary-600 dark:text-primary-400' => ! ($tile['primary'] ?? false)]) />
                <span class="flex flex-col gap-0.5">
                    <span class="text-base font-semibold leading-tight">{{ $tile['label'] }}</span>
                    <span @class(['text-xs leading-snug', 'text-white/80' => $tile['primary'] ?? false, 'text-gray-500 dark:text-gray-400' => ! ($tile['primary'] ?? false)])>{{ $tile['hint'] }}</span>
                </span>
                @if ($tile['badge'] ?? null)
                    <span class="absolute top-3 right-3 flex min-w-6 items-center justify-center rounded-full bg-primary-600 px-1.5 text-xs font-semibold text-white">{{ $tile['badge'] }}</span>
                @endif
            </a>
        @endforeach
    </div>
</x-filament-widgets::widget>
