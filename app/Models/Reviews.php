<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Таблицу reviews не трогаем — оставьте как есть
class Reviews extends Model
{
    protected $fillable = [
        'rating',
        'review',
        'order_id',
        'user_id',
    ];

    protected $hidden = ['id'];

    public static function showByOrder(int $userId)
    {
        return Reviews::select('reviews.review', 'reviews.rating', 'users.name', 'reviews.order_id')
            ->leftJoin('users', 'users.id', '=', 'reviews.user_id')
            ->leftJoin('orders', 'orders.id', '=', 'reviews.order_id')
            ->where('users.id', $userId)
            ->get();
    }
}
