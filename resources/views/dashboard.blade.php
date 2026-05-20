<x-layouts::app :title="__('Кабинет')">
    @if (auth()->user()->type === 'admin')
        <livewire:admin-orders />
    @else
        <livewire:user-orders />
    @endif
</x-layouts::app>
