<x-layouts::auth :title="__('Восстановление пароля')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Забыли пароль?')" :description="__('Введите email — мы отправим ссылку для сброса пароля')" />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-6">
            @csrf

            <flux:input
                name="email"
                :label="__('Email')"
                type="email"
                required
                autofocus
                placeholder="email@example.com"
            />

            <flux:button variant="primary" type="submit" class="w-full" data-test="email-password-reset-link-button">
                {{ __('Отправить ссылку') }}
            </flux:button>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-400">
            <span>{{ __('Или вернитесь к') }}</span>
            <flux:link :href="route('login')" wire:navigate>{{ __('входу') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
