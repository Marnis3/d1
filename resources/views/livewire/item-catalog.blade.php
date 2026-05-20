<div class="space-y-0">

    <div class="bg-[url(https://avatars.mds.yandex.net/i?id=cd5ca1541e3b0f0eb323e5cefd12d046_l-5287252-images-thumbs&n=13)]  bg-no-repeat text-white px-6 py-12">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-3xl font-black tracking-tight mb-3">Каталог залов</h1>
            <p class="text-indigo-300 mb-8">Выберите подходящий зал и оформите заявку онлайн</p>

            <div class="flex flex-wrap justify-center gap-2">
                <span class="inline-flex items-center gap-1.5 bg-white/10 border border-white/20 rounded-full px-4 py-1.5 text-sm font-medium text-indigo-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-400"></span>
                    Мгновенное бронирование
                </span>
                <span class="inline-flex items-center gap-1.5 bg-white/10 border border-white/20 rounded-full px-4 py-1.5 text-sm font-medium text-indigo-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-400"></span>
                    Широкий выбор
                </span>
                <span class="inline-flex items-center gap-1.5 bg-white/10 border border-white/20 rounded-full px-4 py-1.5 text-sm font-medium text-indigo-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-400"></span>
                    Лучшие цены
                </span>
            </div>
        </div>
    </div>

    <div class="p-6">
        <h2 class="text-base font-semibold text-zinc-900 mb-4">Доступные варианты</h2>

        <div class="space-y-3">
            @foreach ($items as $item)
                <div class="flex items-stretch gap-0 bg-white rounded-xl ring-1 ring-zinc-200 overflow-hidden hover:ring-indigo-300 hover:shadow-sm transition-all duration-150">
                    <img
                        src="{{$item->img}}"
                        alt="{{ $item->name }}"
                        class="w-32 sm:w-48 object-cover flex-shrink-0"
                    />
                    <div class="flex flex-col sm:flex-row sm:items-center flex-1 gap-3 p-4">
                        <div class="flex-1">
                            <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600 mb-0.5">
                                {{ $item->type }}
                            </p>
                            <h3 class="text-sm font-bold text-zinc-900 mb-1">{{ $item->name }}</h3>
                            <span class="text-xs text-zinc-400 bg-zinc-100 px-2 py-0.5 rounded-full">
                                До {{ $item->capacity }} чел.
                            </span>
                        </div>

                        <div class="flex sm:flex-col items-center sm:items-end gap-3 sm:gap-2 sm:min-w-[100px]">
                            <span class="text-lg font-black text-indigo-600">
                                {{ $item->price }} <span class="text-xs font-normal text-zinc-400">₽</span>
                            </span>
                            <flux:button
                                wire:click="selectItem({{ $item->id }})"
                                variant="primary"
                                size="sm"
                            >
                                Забронировать
                            </flux:button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <flux:modal wire:model="showModal" class="md:max-w-md">
        @if ($selectedItem)
            <flux:heading size="lg">Оформление заявки</flux:heading>

            <div class="mt-4 rounded-xl bg-zinc-50 border border-zinc-100 divide-y divide-zinc-100">
                <div class="flex justify-between items-center px-4 py-3 text-sm">
                    <span class="text-zinc-500">Объект</span>
                    <span class="font-semibold text-zinc-900">{{ $selectedItem->name }}</span>
                </div>
                <div class="flex justify-between items-center px-4 py-3 text-sm">
                    <span class="text-zinc-500">Тип</span>
                    <span class="font-semibold text-zinc-900">{{ $selectedItem->type }}</span>
                </div>
                <div class="flex justify-between items-center px-4 py-3 text-sm">
                    <span class="text-zinc-500">Вместимость</span>
                    <span class="font-semibold text-zinc-900">{{ $selectedItem->capacity }} чел.</span>
                </div>
                <div class="flex justify-between items-center px-4 py-3 text-sm">
                    <span class="text-zinc-500">Стоимость</span>
                    <span class="font-bold text-indigo-600">{{ $selectedItem->price }} ₽</span>
                </div>
            </div>

            <form wire:submit="placeOrder" class="mt-5 space-y-4">
                <flux:field>
                    <flux:label>Дата</flux:label>
                    <flux:input wire:model="date" type="date" required />
                    <flux:error name="date" />
                </flux:field>

                <flux:field>
                    <flux:label>Способ оплаты</flux:label>
                    <flux:select wire:model="paymentType" required>
                        <flux:select.option value="" disabled selected>Выберите способ</flux:select.option>
                        <flux:select.option value="По карте">По карте</flux:select.option>
                        <flux:select.option value="По номеру телефона">По номеру телефона</flux:select.option>
                    </flux:select>
                    <flux:error name="paymentType" />
                </flux:field>

                <div class="flex gap-3 pt-2">
                    <flux:button type="submit" variant="primary" class="flex-1">Подтвердить</flux:button>
                    <flux:button type="button" wire:click="closeModal" class="flex-1">Отмена</flux:button>
                </div>
            </form>
        @endif
    </flux:modal>

</div>
