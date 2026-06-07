<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Task;

class SupervisionController extends Controller
{
    // Dashboard directeur
    public function index()
    {
        if (Auth::user()->role !== 'directeur') abort(403);

        $profs = User::where('role', 'prof')
                     ->withCount('tasks')
                     ->withCount(['tasks as tasks_todo'       => fn($q) => $q->where('status', 'todo')])
                     ->withCount(['tasks as tasks_inprogress' => fn($q) => $q->where('status', 'in_progress')])
                     ->withCount(['tasks as tasks_done'       => fn($q) => $q->where('status', 'done')])
                     ->get();

        $totalTasks    = Task::count();
        $totalTodo     = Task::where('status', 'todo')->count();
        $totalProgress = Task::where('status', 'in_progress')->count();
        $totalDone     = Task::where('status', 'done')->count();

        return view('supervision', compact(
            'profs', 'totalTasks', 'totalTodo', 'totalProgress', 'totalDone'
        ));
    }

    // Voir tâches d'un prof
    public function showProf($id)
    {
        if (Auth::user()->role !== 'directeur') abort(403);
        $prof  = User::findOrFail($id);
        $tasks = $prof->tasks()->orderBy('created_at', 'desc')->get();
        return view('prof_tasks', compact('prof', 'tasks'));
    }

    // Ajouter un prof
    public function storeProf(Request $request)
    {
        if (Auth::user()->role !== 'directeur') abort(403);

        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'prof',
        ]);

        return back()->with('success', 'Professeur ajouté avec succès !');
    }

    // Supprimer un prof
    public function destroyProf($id)
    {
        if (Auth::user()->role !== 'directeur') abort(403);
        $prof = User::findOrFail($id);
        $prof->delete();
        return back()->with('success', 'Professeur supprimé !');
    }

    // Ajouter une tâche à un prof
    public function storeTask(Request $request, $id)
    {
        if (Auth::user()->role !== 'directeur') abort(403);

        $request->validate([
            'title'    => 'required|string|max:200',
            'priority' => 'in:low,medium,high',
            'status'   => 'in:todo,in_progress,done',
        ]);

        Task::create([
            'user_id'     => $id,
            'title'       => $request->title,
            'description' => $request->description,
            'status'      => $request->status ?? 'todo',
            'priority'    => $request->priority ?? 'medium',
            'due_date'    => $request->due_date ?: null,
        ]);

        return back()->with('success', 'Tâche assignée avec succès !');
    }

    // Supprimer une tâche
    public function destroyTask($id)
    {
        if (Auth::user()->role !== 'directeur') abort(403);
        $task = Task::findOrFail($id);
        $task->delete();
        return back()->with('success', 'Tâche supprimée !');
    }
}