<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// ИЗМЕНИТЬ: Переименуйте класс и файл под сущность из задания
// (Item → Conference, Item.php → Conference.php)
// После переименования обновите use App\Models\Item в Livewire-компонентах
class Item extends Model
{
    // ИЗМЕНИТЬ: Обновите поля под вашу таблицу
    protected $fillable = [
        'name',
        'type',
        'price',
        'capacity', // ИЗМЕНИТЬ: удалите если этого поля нет
        'id',
    ];

    // ИЗМЕНИТЬ: Если переименовали класс — раскомментируйте и обновите:
    // protected $table = 'items';

    public static function showAll()
    {
        return static::all();
    }

    public static function show(int $id): static
    {
        return static::findOrFail($id);
    }
}
