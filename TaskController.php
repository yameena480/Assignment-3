<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::all();

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:3|max:100',
            'description' => 'required|min:5'
        ]);

        Task::create([
            'title' => $request->title,
            'description' => $request->description
        ]);

        return redirect('/tasks')
            ->with('success', 'Task Added Successfully');
    }

    public function edit($id)
    {
        $task = Task::find($id);

        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|min:3|max:100',
            'description' => 'required|min:5'
        ]);

        $task = Task::find($id);

        $task->update([
            'title' => $request->title,
            'description' => $request->description
        ]);

        return redirect('/tasks')
            ->with('success', 'Task Updated Successfully');
    }

    public function destroy($id)
    {
        $task = Task::find($id);

        $task->delete();

        return redirect('/tasks')
            ->with('success', 'Task Deleted Successfully');
    }
}