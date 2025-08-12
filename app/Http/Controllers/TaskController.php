<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Mostrar todas as tarefas
    public function index()
    {
        $tasks = Task::all(); // pega todas as tarefas no banco
        return view('tasks.index', compact('tasks')); // envia para a view
    }

    // Criar nova tarefa
    public function store(Request $request)
    {
        // Validar campo título (obrigatório e max 255 caracteres)
        $request->validate([
            'title' => 'required|max:255'
        ]);

        // Criar tarefa
        Task::create([
            'title' => $request->title,
            'completed' => false,
        ]);

        return redirect()->route('tasks.index'); // volta para a lista
    }

    // Alternar status da tarefa (concluída/não concluída)
    public function toggle(Task $task)
    {
        $task->completed = !$task->completed;
        $task->save();

        return redirect()->route('tasks.index');
    }

    // Apagar tarefa
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index');
    }
}
