<x-layouts::auth :title="__('Подтверждение пароля')">
    <div class="flex flex-col gap-6">
        <x-auth-header
            :title="__('Подтвердите пароль')"
            :description="__('Это защищённая зона. Пожалуйста, подтвердите пароль перед продолжением.')"
        />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('password.confirm.store') }}" class="flex flex-col gap-6">
            @csrf

            <flux:input
                name="password"
                :label="__('Пароль')"
                type="password"
                required
                autocomplete="current-password"
                :placeholder="__('Пароль')"
                viewable
            />

            <flux:button variant="primary" type="submit" class="w-full" data-test="confirm-password-button">
                {{ __('Подтвердить') }}
            </flux:button>
        </form>
    </div>
</x-layouts::auth>
