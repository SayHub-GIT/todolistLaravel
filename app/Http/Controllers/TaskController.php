<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
{
    $search = $request->search;

    $pendingTasks = Task::where('is_done', false)
        ->when($search, fn($q)=>$q->where('title','like',"%$search%"))
        ->latest()
        ->get();

    $completedTasks = Task::where('is_done', true)
        ->when($search, fn($q)=>$q->where('title','like',"%$search%"))
        ->latest()
        ->get();

    return view('tasks.index', compact('pendingTasks','completedTasks','search'));
}


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255'
        ]);

        Task::create([
            'title' => $request->title,
            'is_done' => false
        ]);

        return redirect()->route('task.index');
    }


    public function update(Task $task)
    {
        $task->update([
            'is_done' => !$task->is_done
        ]);

        return back();
    }


    public function destroy(Task $task)
    {
        $task->delete();
        return back();
    }
    public function editTitle(Request $request, Task $task)
{
    $request->validate([
        'title'=>'required|string|max:255'
    ]);

    $task->update([
        'title'=>$request->title
    ]);

    return back();
}
}