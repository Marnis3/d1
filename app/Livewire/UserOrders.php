<?php

namespace App\Livewire;

use App\Models\Orders;
use App\Models\Reviews;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class UserOrders extends Component
{
    public bool   $showReviewModal = false;
    public ?int   $reviewOrderId   = null;
    public string $rating          = '';
    public string $review          = '';

    public function openReviewModal(int $orderId): void
    {
        $this->reviewOrderId   = $orderId;
        $this->rating          = '';
        $this->review          = '';
        $this->showReviewModal = true;
    }

    public function closeReviewModal(): void
    {
        $this->showReviewModal = false;
        $this->reviewOrderId   = null;
    }

    public function submitReview(): void
    {
        $this->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|min:3',
        ]);

        Reviews::create([
            'user_id'  => Auth::id(),
            'order_id' => $this->reviewOrderId,
            'rating'   => $this->rating,
            'review'   => $this->review,
        ]);

        $this->closeReviewModal();

        session()->flash('review_success', 'Отзыв успешно отправлен!');
    }

    public function render()
    {
        $userId = Auth::id();
        return view('livewire.user-orders', [
            'orders'  => Orders::showAll($userId),
            'reviews' => Reviews::showByOrder($userId)->keyBy('order_id'),
        ]);
    }
}
