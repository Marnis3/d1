<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading class="sr-only">{{ __('Настройки внешнего вида') }}</flux:heading>

    <x-settings.layout :heading="__('Внешний вид')" :subheading="__('Настройте тему оформления аккаунта')">
        <flux:radio.group x-data variant="segmented" x-model="$flux.appearance">
            <flux:radio value="light" icon="sun">{{ __('Светлая') }}</flux:radio>
            <flux:radio value="dark" icon="moon">{{ __('Тёмная') }}</flux:radio>
        </flux:radio.group>
    </x-settings.layout>
</section>
