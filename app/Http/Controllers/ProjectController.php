<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the projects.
     */
    public function index(Request $request)
    {
        $query = Project::whereHas('client', function ($q) {
            $q->where('user_id', Auth::id());
        })->with('client');

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter by client
        if ($request->has('client_id') && $request->client_id) {
            $query->where('client_id', $request->client_id);
        }

        $projects = $query->orderBy('created_at', 'desc')->paginate(10);
        $clients = Client::where('user_id', Auth::id())->get();

        return view('projects.index', compact('projects', 'clients'));
    }

    /**
     * Show the form for creating a new project.
     */
    public function create()
    {
        $clients = Client::where('user_id', Auth::id())->get();
        return view('projects.create', compact('clients'));
    }

    /**
     * Store a newly created project in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'deadline' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:planning,progress,completed,cancelled',
            'budget' => 'required|numeric|min:0',
        ]);

        // Verify client belongs to user
        $client = Client::where('id', $validated['client_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        Project::create($validated);

        return redirect()->route('projects.index')
            ->with('success', 'Project created successfully!');
    }

    /**
     * Display the specified project.
     */
    public function show(Project $project)
    {
        $this->authorizeProject($project);

        $project->load(['client', 'tasks', 'invoice']);

        return view('projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified project.
     */
    public function edit(Project $project)
    {
        $this->authorizeProject($project);

        $clients = Client::where('user_id', Auth::id())->get();

        return view('projects.edit', compact('project', 'clients'));
    }

    /**
     * Update the specified project in storage.
     */
    public function update(Request $request, Project $project)
    {
        $this->authorizeProject($project);

        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'deadline' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:planning,progress,completed,cancelled',
            'budget' => 'required|numeric|min:0',
        ]);

        // Verify client belongs to user
        Client::where('id', $validated['client_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $project->update($validated);

        return redirect()->route('projects.index')
            ->with('success', 'Project updated successfully!');
    }

    /**
     * Remove the specified project from storage.
     */
    public function destroy(Project $project)
    {
        $this->authorizeProject($project);

        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully!');
    }

    /**
     * Get projects for a specific client.
     */
    public function byClient(Client $client)
    {
        $this->authorizeClient($client);

        $projects = $client->projects()->orderBy('created_at', 'desc')->get();

        return response()->json($projects);
    }

    /**
     * Authorize that the project belongs to the authenticated user.
     */
    private function authorizeProject(Project $project): void
    {
        if ($project->client->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }

    /**
     * Authorize that the client belongs to the authenticated user.
     */
    private function authorizeClient(Client $client): void
    {
        if ($client->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}

