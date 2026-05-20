<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Конференции.РФ') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-zinc-900 antialiased">

    <section class="bg-indigo-950 text-white">

        <header class="border-b border-indigo-800/50 px-6">
            <div class="max-w-5xl mx-auto h-16 flex items-center justify-between">
                <a href="/" class="flex items-center gap-2.5 font-bold text-white">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <rect x="3" y="3" width="8" height="8" rx="1.5" fill="white" opacity=".9"/>
                            <rect x="13" y="3" width="8" height="8" rx="1.5" fill="white"/>
                            <rect x="3" y="13" width="8" height="8" rx="1.5" fill="white"/>
                            <rect x="13" y="13" width="8" height="8" rx="1.5" fill="white" opacity=".6"/>
                        </svg>
                    </span>
                    <span class="text-sm">Конференции.РФ</span>
                </a>

                <nav class="flex items-center gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="text-sm font-medium px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-500 transition-colors">
                            Кабинет
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-sm font-medium text-indigo-200 hover:text-white transition-colors px-3 py-2">
                            Войти
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="text-sm font-medium px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-500 transition-colors">
                                Начать бесплатно
                            </a>
                        @endif
                    @endauth
                </nav>
            </div>
        </header>

        <div class="max-w-5xl mx-auto px-6 py-24 text-center">
            <span class="inline-block text-xs font-semibold uppercase tracking-widest text-indigo-300 bg-indigo-800/60 border border-indigo-700/50 rounded-full px-3 py-1 mb-6">
                Платформа бронирования
            </span>

            <h1 class="text-5xl lg:text-6xl font-black tracking-tight leading-tight mb-6">
                Умное бронирование<br>
                <span class="text-indigo-400">конференц-залов</span>
            </h1>

            <p class="text-lg text-indigo-200 max-w-xl mx-auto mb-10 leading-relaxed">
                Найдите и забронируйте зал для переговоров, презентаций и деловых встреч.
                Без звонков, без ожидания — всё онлайн.
            </p>

            <div class="flex flex-wrap justify-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center px-6 py-3 rounded-xl bg-white text-indigo-900 font-semibold text-sm hover:bg-indigo-50 transition-colors shadow-lg">
                        Перейти в кабинет →
                    </a>
                @else
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center px-6 py-3 rounded-xl bg-white text-indigo-900 font-semibold text-sm hover:bg-indigo-50 transition-colors shadow-lg">
                            Зарегистрироваться →
                        </a>
                    @endif
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center px-6 py-3 rounded-xl border border-indigo-600/60 text-indigo-200 font-semibold text-sm hover:border-indigo-400 hover:text-white transition-colors">
                        Войти
                    </a>
                @endauth
            </div>
        </div>

        <div class="overflow-hidden leading-none">
            <svg viewBox="0 0 1440 40" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" class="w-full h-10 fill-zinc-50">
                <path d="M0,40 C360,0 1080,0 1440,40 L1440,40 L0,40 Z"/>
            </svg>
        </div>
    </section>

    <section class="bg-zinc-50 py-16 px-6">
        <div class="max-w-5xl mx-auto">
            <div class="text-center mb-10">
                <h2 class="text-2xl font-bold text-zinc-900 mb-2">Популярные форматы</h2>
                <p class="text-sm text-zinc-500">Подберите зал под любую задачу</p>
            </div>

            <div class="relative overflow-hidden rounded-2xl shadow-sm ring-1 ring-zinc-200">
                <div data-slider-track class="flex" style="transition: transform 0.5s ease-in-out;">

                    <div class="min-w-full flex flex-col md:flex-row">
                        <div class="md:w-2/5 bg-indigo-600 flex flex-col items-center justify-center p-10 text-white min-h-[220px]">
                            <div class="w-16 h-16 rounded-2xl bg-white/20 ring-1 ring-white/30 flex items-center justify-center mb-5">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
                                    <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <p class="text-lg font-bold">Переговорная</p>
                            <p class="text-indigo-200 text-sm mt-1">до 12 мест</p>
                        </div>
                        <div class="flex-1 bg-white p-8 md:p-10 flex flex-col justify-center">
                            <p class="text-xs font-bold uppercase tracking-widest text-indigo-600 mb-3">Малый формат</p>
                            <h3 class="text-xl font-bold text-zinc-900 mb-3">Переговорная комната</h3>
                            <p class="text-sm text-zinc-500 leading-relaxed mb-6">Идеальна для деловых встреч, переговоров с клиентами и коротких рабочих сессий. Оснащена экраном и флипчартом.</p>
                            <div class="flex gap-8">
                                <div>
                                    <p class="text-xs text-zinc-400 mb-0.5">Вместимость</p>
                                    <p class="text-sm font-bold text-zinc-900">6–12 чел.</p>
                                </div>
                                <div>
                                    <p class="text-xs text-zinc-400 mb-0.5">Стоимость</p>
                                    <p class="text-sm font-bold text-indigo-600">от 2 000 ₽/час</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="min-w-full flex flex-col md:flex-row">
                        <div class="md:w-2/5 bg-emerald-600 flex flex-col items-center justify-center p-10 text-white min-h-[220px]">
                            <div class="w-16 h-16 rounded-2xl bg-white/20 ring-1 ring-white/30 flex items-center justify-center mb-5">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
                                    <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <p class="text-lg font-bold">Конференц-зал</p>
                            <p class="text-emerald-200 text-sm mt-1">до 50 мест</p>
                        </div>
                        <div class="flex-1 bg-white p-8 md:p-10 flex flex-col justify-center">
                            <p class="text-xs font-bold uppercase tracking-widest text-emerald-600 mb-3">Средний формат</p>
                            <h3 class="text-xl font-bold text-zinc-900 mb-3">Конференц-зал</h3>
                            <p class="text-sm text-zinc-500 leading-relaxed mb-6">Подходит для семинаров, корпоративных встреч и воркшопов. Оборудован проектором, микрофонами и системой видеосвязи.</p>
                            <div class="flex gap-8">
                                <div>
                                    <p class="text-xs text-zinc-400 mb-0.5">Вместимость</p>
                                    <p class="text-sm font-bold text-zinc-900">20–50 чел.</p>
                                </div>
                                <div>
                                    <p class="text-xs text-zinc-400 mb-0.5">Стоимость</p>
                                    <p class="text-sm font-bold text-emerald-600">от 5 000 ₽/час</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="min-w-full flex flex-col md:flex-row">
                        <div class="md:w-2/5 bg-violet-600 flex flex-col items-center justify-center p-10 text-white min-h-[220px]">
                            <div class="w-16 h-16 rounded-2xl bg-white/20 ring-1 ring-white/30 flex items-center justify-center mb-5">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
                                    <path d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <p class="text-lg font-bold">Мультимедийный</p>
                            <p class="text-violet-200 text-sm mt-1">до 100 мест</p>
                        </div>
                        <div class="flex-1 bg-white p-8 md:p-10 flex flex-col justify-center">
                            <p class="text-xs font-bold uppercase tracking-widest text-violet-600 mb-3">Крупный формат</p>
                            <h3 class="text-xl font-bold text-zinc-900 mb-3">Мультимедийный зал</h3>
                            <p class="text-sm text-zinc-500 leading-relaxed mb-6">Оснащён профессиональным звуком, большим экраном и сценой. Идеален для презентаций, конференций и корпоративных мероприятий.</p>
                            <div class="flex gap-8">
                                <div>
                                    <p class="text-xs text-zinc-400 mb-0.5">Вместимость</p>
                                    <p class="text-sm font-bold text-zinc-900">50–100 чел.</p>
                                </div>
                                <div>
                                    <p class="text-xs text-zinc-400 mb-0.5">Стоимость</p>
                                    <p class="text-sm font-bold text-violet-600">от 8 000 ₽/час</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <button data-slider-prev
                    class="absolute left-3 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-white shadow-md ring-1 ring-zinc-200 flex items-center justify-center hover:bg-zinc-50 transition-colors">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M15 19l-7-7 7-7" stroke="#374151" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <button data-slider-next
                    class="absolute right-3 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-white shadow-md ring-1 ring-zinc-200 flex items-center justify-center hover:bg-zinc-50 transition-colors">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M9 5l7 7-7 7" stroke="#374151" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>

            <div class="flex justify-center gap-2 mt-5">
                <button data-slider-dot class="w-2.5 h-2.5 rounded-full bg-indigo-600 cursor-pointer transition-opacity" style="opacity:1"></button>
                <button data-slider-dot class="w-2.5 h-2.5 rounded-full bg-indigo-600 cursor-pointer transition-opacity" style="opacity:0.3"></button>
                <button data-slider-dot class="w-2.5 h-2.5 rounded-full bg-indigo-600 cursor-pointer transition-opacity" style="opacity:0.3"></button>
            </div>
        </div>
    </section>

    <section class="py-20 px-6 bg-white">
        <div class="max-w-5xl mx-auto">
            <h2 class="text-2xl font-bold text-center text-zinc-900 mb-12">
                Всё что нужно для бронирования
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-6 rounded-2xl bg-indigo-50 border border-indigo-100">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center mb-4">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                            <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold text-zinc-900 mb-2">Мгновенное бронирование</h3>
                    <p class="text-sm text-zinc-500 leading-relaxed">Выберите дату и зал — заявка оформляется за 30 секунд без лишних шагов.</p>
                </div>

                <div class="p-6 rounded-2xl bg-indigo-50 border border-indigo-100">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center mb-4">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                            <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold text-zinc-900 mb-2">Каталог залов</h3>
                    <p class="text-sm text-zinc-500 leading-relaxed">Просматривайте доступные залы с характеристиками и ценами в режиме реального времени.</p>
                </div>

                <div class="p-6 rounded-2xl bg-indigo-50 border border-indigo-100">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center mb-4">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                            <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold text-zinc-900 mb-2">История заявок</h3>
                    <p class="text-sm text-zinc-500 leading-relaxed">Отслеживайте статус заявок и историю бронирований в личном кабинете.</p>
                </div>
            </div>
        </div>
    </section>

</body>
</html>
