<div class="p-6 space-y-6">

    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-zinc-200 pb-5">
        <div>
            <h2 class="text-xl font-bold text-zinc-900">Панель администратора</h2>
            <p class="text-sm text-zinc-400 mt-0.5">Управление заявками · Всего: {{ $stats['total'] }}</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 border border-amber-200 px-3 py-1 text-sm font-medium text-amber-700">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                {{ $stats['new'] }} новых
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 border border-indigo-200 px-3 py-1 text-sm font-medium text-indigo-700">
                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                {{ $stats['in_progress'] }} в работе
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200 px-3 py-1 text-sm font-medium text-emerald-700">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                {{ $stats['done'] }} завершено
            </span>
        </div>
    </div>

    <div class="rounded-xl ring-1 ring-zinc-200 overflow-hidden">

        <div class="hidden md:grid grid-cols-[2rem_1fr_6rem_6rem_7rem_8rem] gap-4 px-5 py-3 bg-zinc-50 border-b border-zinc-100 text-xs font-semibold text-zinc-400 uppercase tracking-wide">
            <span>#</span>
            <span>Объект</span>
            <span>Дата</span>
            <span>Стоимость</span>
            <span>Статус</span>
            <span></span>
        </div>

        @foreach ($orders as $order)
            @php
                $badgeColor = match($order->status) {
                    'Новая'       => 'amber',
                    'В обработке' => 'blue',
                    'Завершена'   => 'green',
                    default       => 'zinc',
                };
            @endphp

            <div class="flex flex-col md:grid md:grid-cols-[2rem_1fr_6rem_6rem_7rem_8rem] gap-2 md:gap-4 md:items-center px-5 py-4 border-b border-zinc-100 last:border-0 hover:bg-zinc-50/70 transition-colors">
                <span class="hidden md:block text-xs font-mono text-zinc-300">{{ $order->id }}</span>

                <div>
                    <p class="text-sm font-semibold text-zinc-900">{{ $order->item_name }}</p>
                    <p class="text-xs text-zinc-400">{{ $order->item_type }}</p>
                </div>

                <span class="text-sm text-zinc-500">{{ $order->date }}</span>

                <span class="text-sm font-bold text-emerald-600">{{ $order->price }} ₽</span>

                <flux:badge :color="$badgeColor" size="sm">{{ $order->status }}</flux:badge>

                <div class="md:text-right">
                    @if ($order->status !== 'Завершена')
                        <flux:button
                            wire:click="advanceOrder({{ $order->id }}, '{{ $order->status }}')"
                            variant="primary"
                            size="sm"
                        >
                            {{ $this->advanceBtnLabel($order->status) }}
                        </flux:button>
                    @else
                        <span class="text-xs text-zinc-400 font-medium">Завершена</span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

</div>
