<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading class="sr-only">{{ __('Настройки профиля') }}</flux:heading>

    <x-settings.layout :heading="__('Профиль')" :subheading="__('Обновите имя и адрес электронной почты')">
        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            <div>
                <flux:input wire:model="name" :label="__('ФИО')" type="text" required autofocus autocomplete="name" placeholder="Фамилия Имя Отчество" />
                <flux:error name="name" />
            </div>

            <div>
                <flux:input wire:model="email" :label="__('Email')" type="email" required autocomplete="email" />
                <flux:error name="email" />

                @if ($this->hasUnverifiedEmail)
                    <div>
                        <flux:text class="mt-4">
                            {{ __('Ваш email не подтверждён.') }}

                            <flux:link class="text-sm cursor-pointer" wire:click.prevent="resendVerificationNotification">
                                {{ __('Нажмите, чтобы отправить письмо повторно.') }}
                            </flux:link>
                        </flux:text>

                        @if (session('status') === 'verification-link-sent')
                            <flux:text class="mt-2 font-medium !dark:text-green-400 !text-green-600">
                                {{ __('Новая ссылка для подтверждения отправлена на ваш email.') }}
                            </flux:text>
                        @endif
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full">{{ __('Сохранить') }}</flux:button>
                </div>

                <x-action-message class="me-3" on="profile-updated">
                    {{ __('Сохранено.') }}
                </x-action-message>
            </div>
        </form>

        @if ($this->showDeleteUser)
            <livewire:settings.delete-user-form />
        @endif
    </x-settings.layout>
</section>
