<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function store(Request $request)
    {
        // 1. Валидация данных (проверяем, чтобы всё было заполнено правильно)
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'topic' => 'required|string|max:255',
            'task_content' => 'required|string',
        ]);

        // 2. Создание задачи через модель
        // Мы берем данные из валидации и добавляем ID текущего пользователя
        Task::create([
            'title' => $validated['title'],
            'topic' => $validated['topic'],
            'task_content' => $validated['task_content'],
            'user_id' => Auth::id(), // Автоматически берем ID залогиненного юзера
        ]);

        // 3. Ответ (редирект или JSON)
        return redirect()->back()->with('success', 'Задача успешно создана!');
    }
}
