<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-indigo-50 antialiased dark:bg-zinc-950">
        <div class="flex min-h-svh flex-col items-center justify-center p-6 md:p-10">
            <div class="w-full max-w-md">
                <div class="overflow-hidden rounded-2xl shadow-xl ring-1 ring-indigo-200 dark:ring-indigo-900/50">
                    <div class="bg-indigo-600 px-8 py-5">
                        <a href="{{ route('home') }}" class="flex items-center gap-2.5" wire:navigate>
                            <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-white/20 ring-1 ring-white/30">
                                <x-app-logo-icon class="size-4 fill-current text-white" />
                            </span>
                            <span class="text-sm font-semibold tracking-wide text-white">
                                {{ config('app.name', 'Конференции.РФ') }}
                            </span>
                        </a>
                    </div>
                    <div class="bg-white px-8 py-8 dark:bg-zinc-900">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
        @fluxScripts
    </body>
</html>
