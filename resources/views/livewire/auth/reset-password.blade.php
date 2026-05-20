<x-layouts::auth :title="__('Сброс пароля')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Сброс пароля')" :description="__('Введите новый пароль ниже')" />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-6">
            @csrf
            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            <flux:input
                name="email"
                value="{{ request('email') }}"
                :label="__('Email')"
                type="email"
                required
                autocomplete="email"
            />

            <flux:input
                name="password"
                :label="__('Новый пароль')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Новый пароль')"
                viewable
            />

            <flux:input
                name="password_confirmation"
                :label="__('Подтвердите пароль')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Подтвердите пароль')"
                viewable
            />

            <div class="flex items-center justify-end">
                <flux:button type="submit" variant="primary" class="w-full" data-test="reset-password-button">
                    {{ __('Сохранить пароль') }}
                </flux:button>
            </div>
        </form>
    </div>
</x-layouts::auth>
