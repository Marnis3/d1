@php
    $navItems = [
        ['label' => 'Профиль',     'route' => 'profile.edit'],
        ['label' => 'Пароль',      'route' => 'user-password.edit'],
        ['label' => 'Внешний вид', 'route' => 'appearance.edit'],
    ];
    if (Laravel\Fortify\Features::canManageTwoFactorAuthentication()) {
        array_splice($navItems, 2, 0, [['label' => '2FA', 'route' => 'two-factor.show']]);
    }
@endphp

<div class="space-y-8">
    <div class="flex flex-wrap gap-0 border-b border-zinc-200 dark:border-zinc-700 overflow-x-auto">
        @foreach ($navItems as $tab)
            <a
                href="{{ route($tab['route']) }}"
                wire:navigate
                class="px-4 py-2.5 text-sm font-medium whitespace-nowrap border-b-2 -mb-px transition-colors
                    {{ request()->routeIs($tab['route'])
                        ? 'border-indigo-600 text-indigo-600 dark:border-indigo-400 dark:text-indigo-400'
                        : 'border-transparent text-zinc-500 hover:text-zinc-800 hover:border-zinc-300 dark:text-zinc-400 dark:hover:text-zinc-200' }}"
            >
                {{ $tab['label'] }}
            </a>
        @endforeach
    </div>

    <div>
        @if($heading ?? null)
            <div class="mb-5">
                <h2 class="text-base font-semibold text-zinc-900 dark:text-white">{{ $heading }}</h2>
                @if($subheading ?? null)
                    <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">{{ $subheading }}</p>
                @endif
            </div>
        @endif
        <div class="w-full max-w-lg">
            {{ $slot }}
        </div>
    </div>
</div>
