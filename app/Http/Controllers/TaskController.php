<?php
namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(Request $request, Project $project)
    {
        
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project->tasks()->create($request->only('title', 'description'));
        return back();
    }

    public function toggle(Task $task)
    {
       
        $task->update([
            'status' => $task->status === 'completed' ? 'pending' : 'completed'
        ]);
        return back();
    }

    public function destroy(Task $task)
    {
       
        $task->delete();
        return back();
    }
}