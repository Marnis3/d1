<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    // ИЗМЕНИТЬ: Замените item_id → ваша_сущность_id (совпадает с FK в миграции)
    protected $fillable = [
        'payment_type',
        'date',
        'item_id',   // ИЗМЕНИТЬ: item_id → ваша_сущность_id
        'user_id',
        'status',
        'id',
    ];

    // Заказы конкретного пользователя (для UserOrders)
    public static function showAll(int $userId)
    {
        return Orders::select(
            'orders.id',
            // ИЗМЕНИТЬ: Замените поля items.* на поля вашей таблицы.
            // Псевдонимы (as item_name, as item_type) используются в Blade-шаблоне
            'items.name as item_name',
            'items.type as item_type',
            'items.price',
            'orders.payment_type',
            'orders.date',
            'orders.status'
        )
        // ИЗМЕНИТЬ: Замените 'items' на вашу таблицу и 'orders.item_id' на ваш FK
        ->leftJoin('items', 'items.id', '=', 'orders.item_id')
        ->leftJoin('users', 'users.id', '=', 'orders.user_id')
        ->where('users.id', $userId)
        ->get();
    }

    // Все заказы (для AdminOrders)
    public static function showAll1()
    {
        return Orders::select(
            'orders.id',
            // ИЗМЕНИТЬ: те же псевдонимы что и в showAll выше
            'items.name as item_name',
            'items.type as item_type',
            'items.price',
            'orders.payment_type',
            'orders.date',
            'orders.status'
        )
        // ИЗМЕНИТЬ: то же что выше
        ->leftJoin('items', 'items.id', '=', 'orders.item_id')
        ->leftJoin('users', 'users.id', '=', 'orders.user_id')
        ->get();
    }
}
