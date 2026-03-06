<?php

namespace App\Http\Controllers\Api;

use App\Models\Client;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    /**
     * Display a listing of the projects.
     */
    public function index(Request $request)
    {
        $query = Project::whereHas('client', function ($q) {
            $q->where('user_id', Auth::id());
        })->with('client');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        $projects = $query->orderBy('created_at', 'desc')->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $projects,
        ]);
    }

    /**
     * Store a newly created project.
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

        Client::where('id', $validated['client_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $project = Project::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Project created successfully',
            'data' => $project,
        ], 201);
    }

    /**
     * Display the specified project.
     */
    public function show(Project $project)
    {
        $this->authorizeProject($project);
        $project->load(['client', 'tasks', 'invoice']);

        return response()->json([
            'success' => true,
            'data' => $project,
        ]);
    }

    /**
     * Update the specified project.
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

        Client::where('id', $validated['client_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $project->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Project updated successfully',
            'data' => $project,
        ]);
    }

    /**
     * Remove the specified project.
     */
    public function destroy(Project $project)
    {
        $this->authorizeProject($project);
        $project->delete();

        return response()->json([
            'success' => true,
            'message' => 'Project deleted successfully',
        ]);
    }

    /**
     * Get projects by client.
     */
    public function byClient(Client $client)
    {
        $this->authorizeClient($client);
        $projects = $client->projects()->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $projects,
        ]);
    }

    private function authorizeProject(Project $project): void
    {
        if ($project->client->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }

    private function authorizeClient(Client $client): void
    {
        if ($client->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}

