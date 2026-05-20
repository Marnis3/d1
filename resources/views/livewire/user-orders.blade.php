<div class="p-6 space-y-6">

    @if (session('review_success'))
        <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
            {{ session('review_success') }}
        </div>
    @endif

    <div class="border-b border-zinc-200 pb-5">
        <h2 class="text-xl font-bold text-zinc-900">Мои заявки</h2>
        <p class="text-sm text-zinc-400 mt-0.5">История ваших обращений</p>
    </div>

    @if ($orders->isEmpty())
        <div class="rounded-xl border-2 border-dashed border-zinc-200 py-16 text-center">
            <div class="w-12 h-12 rounded-full bg-indigo-50 flex items-center justify-center mx-auto mb-4">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke="#4f46e5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <p class="text-sm font-semibold text-zinc-900 mb-1">Заявок пока нет</p>
            <p class="text-sm text-zinc-400">
                Перейдите в <a href="{{ route('catalog') }}" wire:navigate class="text-indigo-600 hover:text-indigo-700 font-medium underline">каталог</a>, чтобы оформить первую заявку
            </p>
        </div>

    @else
        <div class="rounded-xl ring-1 ring-zinc-200 overflow-hidden">

            <div class="hidden md:grid grid-cols-[2rem_1fr_6rem_6rem_7rem_7rem] gap-4 px-5 py-3 bg-zinc-50 border-b border-zinc-100 text-xs font-semibold text-zinc-400 uppercase tracking-wide">
                <span>#</span>
                <span>Объект</span>
                <span>Дата</span>
                <span>Стоимость</span>
                <span>Статус</span>
                <span></span>
            </div>

            @foreach ($orders as $order)
                @php
                    $review = $reviews->get($order->id);
                    $badgeColor = match($order->status) {
                        'Новая'       => 'amber',
                        'В обработке' => 'blue',
                        'Завершена'   => 'green',
                        default       => 'zinc',
                    };
                @endphp

                <div class="border-b border-zinc-100 last:border-0">
                    <div class="flex flex-col md:grid md:grid-cols-[2rem_1fr_6rem_6rem_7rem_7rem] gap-2 md:gap-4 md:items-center px-5 py-4 hover:bg-zinc-50/70 transition-colors">
                        <span class="hidden md:block text-xs font-mono text-zinc-300">{{ $order->id }}</span>

                        <div>
                            <p class="text-sm font-semibold text-zinc-900">{{ $order->item_name }}</p>
                            <p class="text-xs text-zinc-400">{{ $order->item_type }} · {{ $order->payment_type }}</p>
                        </div>

                        <span class="text-sm text-zinc-500">{{ $order->date }}</span>

                        <span class="text-sm font-bold text-emerald-600">{{ $order->price }} ₽</span>

                        <flux:badge :color="$badgeColor" size="sm">{{ $order->status }}</flux:badge>

                        <div class="md:text-right">
                            @if ($order->status === 'Завершена' && !$review)
                                <flux:button
                                    wire:click="openReviewModal({{ $order->id }})"
                                    variant="ghost"
                                    size="sm"
                                >
                                    Отзыв
                                </flux:button>
                            @endif
                        </div>
                    </div>

                    @if ($review)
                        <div class="px-5 pb-4 pt-0">
                            <div class="flex items-start gap-3 rounded-lg bg-indigo-50 border border-indigo-100 p-3">
                                <div class="flex gap-0.5 flex-shrink-0 pt-0.5">
                                    @for ($s = 1; $s <= 5; $s++)
                                        <span class="{{ $s <= (int)$review->rating ? 'text-amber-400' : 'text-zinc-200' }} text-sm">★</span>
                                    @endfor
                                </div>
                                <p class="text-sm text-zinc-600 leading-relaxed">{{ $review->review }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    <flux:modal wire:model="showReviewModal" class="md:max-w-md">
        <flux:heading size="lg">Оставьте отзыв</flux:heading>

        <form wire:submit="submitReview" class="mt-5 space-y-4">
            <flux:field>
                <flux:label>Оценка</flux:label>
                <div class="flex gap-2 mt-1">
                    @foreach ([1, 2, 3, 4, 5] as $n)
                        <label class="flex-1">
                            <input type="radio" wire:model="rating" value="{{ $n }}" class="sr-only peer" />
                            <span class="block text-center py-2 border border-zinc-200 rounded-lg text-sm font-bold cursor-pointer
                                peer-checked:bg-indigo-600 peer-checked:text-white peer-checked:border-indigo-600
                                hover:border-indigo-400 dark:text-zinc-300 transition-colors">
                                {{ $n }}
                            </span>
                        </label>
                    @endforeach
                </div>
                <flux:error name="rating" />
            </flux:field>

            <flux:field>
                <flux:label>Отзыв</flux:label>
                <flux:textarea wire:model="review" rows="4" placeholder="Напишите ваш отзыв..." />
                <flux:error name="review" />
            </flux:field>

            <div class="flex gap-3 pt-2">
                <flux:button type="submit" variant="primary" class="flex-1">Отправить</flux:button>
                <flux:button type="button" wire:click="closeReviewModal" class="flex-1">Отмена</flux:button>
            </div>
        </form>
    </flux:modal>

</div>
