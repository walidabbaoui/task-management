<?php
namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = auth()->user()->projects();

        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $projects = $query->withCount('tasks')->latest()->get();
        return view('projects.index', compact('projects'));
    }

    public function create() { return view('projects.create'); }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        auth()->user()->projects()->create($request->only('title', 'description'));
        return redirect()->route('projects.index');
    }

    public function show(Project $project)
    {

        $query = $project->tasks();
        if (request('search')) {
            $query->where('title', 'like', '%' . request('search') . '%');
        }

        $tasks = $query->latest()->get();
        return view('projects.show', compact('project', 'tasks'));
    }

    public function edit(Project $project)
    {
        
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project->update($request->only('title', 'description'));
        return redirect()->route('projects.show', $project);
    }

    public function destroy(Project $project)
    {
        
        $project->delete();
        return redirect()->route('projects.index');
    }
}