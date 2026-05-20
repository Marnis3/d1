<?php

namespace App\Livewire;

use App\Models\Orders;
use Livewire\Component;

class AdminOrders extends Component
{
    public function advanceOrder(int $orderId, string $currentStatus): void
    {
        $nextStatus = match ($currentStatus) {
            'Новая'       => 'В обработке',
            'В обработке' => 'Завершена',
            default       => $currentStatus,
        };

        Orders::findOrFail($orderId)->update(['status' => $nextStatus]);
    }

    public function advanceBtnLabel(string $status): string
    {
        return match ($status) {
            'Новая'       => 'Принять заявку',
            'В обработке' => 'Завершить',
            default       => '',
        };
    }

    public function render()
    {
        $orders = Orders::showAll1();
        return view('livewire.admin-orders', [
            'orders' => $orders,
            'stats'  => [
                'total'       => $orders->count(),
                'new'         => $orders->where('status', 'Новая')->count(),
                'in_progress' => $orders->where('status', 'В обработке')->count(),
                'done'        => $orders->where('status', 'Завершена')->count(),
            ],
        ]);
    }
}
