<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the tasks.
     */
    public function index(Request $request)
    {
        $query = Task::whereHas('project.client', function ($q) {
            $q->where('user_id', Auth::id());
        })->with('project.client');

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->has('priority') && $request->priority) {
            $query->where('priority', $request->priority);
        }

        // Filter by project
        if ($request->has('project_id') && $request->project_id) {
            $query->where('project_id', $request->project_id);
        }

        $tasks = $query->orderBy('created_at', 'desc')->paginate(10);
        $projects = Project::whereHas('client', function ($q) {
            $q->where('user_id', Auth::id());
        })->get();

        return view('tasks.index', compact('tasks', 'projects'));
    }

    /**
     * Show the form for creating a new task.
     */
    public function create()
    {
        $projects = Project::whereHas('client', function ($q) {
            $q->where('user_id', Auth::id());
        })->get();

        return view('tasks.create', compact('projects'));
    }

    /**
     * Store a newly created task in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:todo,doing,done',
            'priority' => 'required|in:low,medium,high',
            'deadline' => 'nullable|date',
        ]);

        // Verify project belongs to user
        $project = Project::whereHas('client', function ($q) {
            $q->where('user_id', Auth::id());
        })->findOrFail($validated['project_id']);

        Task::create($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully!');
    }

    /**
     * Display the specified task.
     */
    public function show(Task $task)
    {
        $this->authorizeTask($task);

        $task->load(['project.client']);

        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified task.
     */
    public function edit(Task $task)
    {
        $this->authorizeTask($task);

        $projects = Project::whereHas('client', function ($q) {
            $q->where('user_id', Auth::id());
        })->get();

        return view('tasks.edit', compact('task', 'projects'));
    }

    /**
     * Update the specified task in storage.
     */
    public function update(Request $request, Task $task)
    {
        $this->authorizeTask($task);

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:todo,doing,done',
            'priority' => 'required|in:low,medium,high',
            'deadline' => 'nullable|date',
        ]);

        // Verify project belongs to user
        Project::whereHas('client', function ($q) {
            $q->where('user_id', Auth::id());
        })->findOrFail($validated['project_id']);

        $task->update($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Task updated successfully!');
    }

    /**
     * Remove the specified task from storage.
     */
    public function destroy(Task $task)
    {
        $this->authorizeTask($task);

        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Task deleted successfully!');
    }

    /**
     * Update task status (for quick actions).
     */
    public function updateStatus(Request $request, Task $task)
    {
        $this->authorizeTask($task);

        $validated = $request->validate([
            'status' => 'required|in:todo,doing,done',
        ]);

        $task->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => 'Task status updated successfully!',
        ]);
    }

    /**
     * Authorize that the task belongs to the authenticated user.
     */
    private function authorizeTask(Task $task): void
    {
        if ($task->project->client->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}

