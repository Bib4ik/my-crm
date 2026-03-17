<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id(); // Уникальный номер
            $table->foreignId('user_id'); // Айди юзера который создал данную задачу
            $table->string('title'); // Название задачи
            $table->string('topic'); // Тема задачи
            $table->text('task_content'); // Описание задачи
            $table->timestamps(); // Добавляет колонки в которых будет время создания и редактирования задачи
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks'); //Для удаления таблицы
    }
};
