<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading class="sr-only">{{ __('Настройки пароля') }}</flux:heading>

    <x-settings.layout :heading="__('Пароль')" :subheading="__('Используйте длинный случайный пароль для безопасности аккаунта')">
        <form method="POST" wire:submit="updatePassword" class="mt-6 space-y-6">
            <div>
                <flux:input
                    wire:model="current_password"
                    :label="__('Текущий пароль')"
                    type="password"
                    required
                    autocomplete="current-password"
                    viewable
                />
                <flux:error name="current_password" />
            </div>

            <div>
                <flux:input
                    wire:model="password"
                    :label="__('Новый пароль')"
                    type="password"
                    required
                    autocomplete="new-password"
                    viewable
                />
                <flux:error name="password" />
            </div>

            <div>
                <flux:input
                    wire:model="password_confirmation"
                    :label="__('Подтвердите пароль')"
                    type="password"
                    required
                    autocomplete="new-password"
                    viewable
                />
                <flux:error name="password_confirmation" />
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full">{{ __('Сохранить') }}</flux:button>
                </div>

                <x-action-message class="me-3" on="password-updated">
                    {{ __('Сохранено.') }}
                </x-action-message>
            </div>
        </form>
    </x-settings.layout>
</section>
