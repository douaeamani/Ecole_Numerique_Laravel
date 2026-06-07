<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;

class TaskController extends Controller
{
    // Afficher le dashboard
    public function index()
    {
        $tasks = Auth::user()->tasks()->orderBy('created_at', 'desc')->get();
        return view('dashboard', compact('tasks'));
    }

    // Créer une tâche
    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:200',
            'priority' => 'in:low,medium,high',
            'status'   => 'in:todo,in_progress,done',
        ]);

        Auth::user()->tasks()->create([
            'title'       => $request->title,
            'description' => $request->description,
            'status'      => $request->status ?? 'todo',
            'priority'    => $request->priority ?? 'medium',
            'due_date'    => $request->due_date ?: null,
        ]);

        return back()->with('success', 'Tâche créée avec succès !');
    }

    // Modifier une tâche
    public function update(Request $request, Task $task)
    {
        if ($task->user_id !== Auth::id()) abort(403);

        $request->validate([
            'title'    => 'required|string|max:200',
            'priority' => 'in:low,medium,high',
            'status'   => 'in:todo,in_progress,done',
        ]);

        $task->update([
            'title'       => $request->title,
            'description' => $request->description,
            'status'      => $request->status,
            'priority'    => $request->priority,
            'due_date'    => $request->due_date ?: null,
        ]);

        return back()->with('success', 'Tâche mise à jour !');
    }

    // Supprimer une tâche
    public function destroy(Task $task)
    {
        if ($task->user_id !== Auth::id()) abort(403);
        $task->delete();
        return back()->with('success', 'Tâche supprimée !');
    }

    // Changer le statut
    public function updateStatus(Request $request, Task $task)
    {
        if ($task->user_id !== Auth::id()) abort(403);

        $task->update(['status' => $request->status]);
        return back()->with('success', 'Statut mis à jour !');
    }
}