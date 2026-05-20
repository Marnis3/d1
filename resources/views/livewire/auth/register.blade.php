<x-layouts::auth :title="__('Регистрация')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Создать аккаунт')" :description="__('Введите данные для регистрации')" />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
            @csrf

            <flux:input
                name="name"
                :label="__('ФИО')"
                :value="old('name')"
                type="text"
                required
                autofocus
                autocomplete="name"
                :placeholder="__('Фамилия Имя Отчество')"
            />
            <flux:error name="name" />

            <flux:input
                name="login"
                :label="__('Логин')"
                :value="old('login')"
                type="text"
                required
                autocomplete="username"
                :placeholder="__('Имя пользователя')"
            />
            <flux:error name="login" />

            <flux:input
                name="email"
                :label="__('Email')"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com"
            />
            <flux:error name="email" />

            <flux:input
                name="phone"
                :label="__('Телефон')"
                :value="old('phone')"
                type="tel"
                required
                autocomplete="tel"
                placeholder="+7 (999) 000-00-00"
            />
            <flux:error name="phone" />

            <flux:input
                name="password"
                :label="__('Пароль')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Пароль')"
                viewable
            />
            <flux:error name="password" />

            <flux:input
                name="password_confirmation"
                :label="__('Подтвердите пароль')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Подтвердите пароль')"
                viewable
            />
            <flux:error name="password_confirmation" />

            <flux:button type="submit" variant="primary" class="w-full" data-test="register-user-button">
                {{ __('Создать аккаунт') }}
            </flux:button>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>{{ __('Уже есть аккаунт?') }}</span>
            <flux:link :href="route('login')" wire:navigate>{{ __('Войти') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
