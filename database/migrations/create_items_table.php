<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->string('name');
            $table->enum('type', ['Аудитория', 'Коворкинг', 'Кинозал']);
            $table->integer('price');
            $table->integer('capacity');
            $table->string('img');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
