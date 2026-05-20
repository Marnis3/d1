<?php

namespace App\Livewire;

use App\Models\Item;
use App\Models\Orders;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Каталог')]
class ItemCatalog extends Component
{
    public bool   $showModal    = false;
    public ?int   $selectedId   = null;
    public string $date         = '';
    public string $paymentType  = '';

    public function selectItem(int $id): void
    {
        $this->selectedId  = $id;
        $this->date        = '';
        $this->paymentType = '';
        $this->showModal   = true;
    }

    public function closeModal(): void
    {
        $this->showModal  = false;
        $this->selectedId = null;
    }

    public function placeOrder(): void
    {
        $this->validate([
            'date'        => 'required|string',
            'paymentType' => 'required|string',
        ]);

        Orders::create([
            'user_id'      => Auth::id(),
            'item_id'      => $this->selectedId,
            'date'         => $this->date,
            'payment_type' => $this->paymentType,
            'status'       => 'Новая',
        ]);

        $this->closeModal();

        $this->redirect(route('dashboard'), navigate: true);
    }

    public function render()
    {
        return view('livewire.item-catalog', [
            'items'        => Item::showAll(),
            'selectedItem' => $this->selectedId ? Item::find($this->selectedId) : null,
        ]);
    }
}
