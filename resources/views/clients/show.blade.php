@extends('layouts.app')

@section('title', $client->name)

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">{{ $client->name }}</h1>
            <div class="flex space-x-2">
                <a href="{{ route('clients.edit', $client) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <a href="{{ route('clients.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium py-2 px-4 rounded-lg">
                    Back
                </a>
            </div>
        </div>

        <!-- Client Info -->
        <div class="bg-white shadow rounded-lg mb-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Client Information</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Email</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $client->email }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Phone</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $client->phone ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Company</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $client->company ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Address</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $client->address ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Projects -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-medium text-gray-900">Projects</h3>
                <a href="{{ route('projects.create') }}?client_id={{ $client->id }}" class="text-indigo-600 hover:text-indigo-900">
                    <i class="fas fa-plus mr-1"></i>Add Project
                </a>
            </div>
            <div class="p-6">
                @if($client->projects->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($client->projects as $project)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                            <div class="flex justify-between items-start mb-2">
                                <h4 class="font-medium text-gray-900">{{ $project->name }}</h4>
                                <span class="px-2 py-1 text-xs font-medium rounded-full 
                                    @if($project->status == 'completed') bg-green-100 text-green-800
                                    @elseif($project->status == 'progress') bg-blue-100 text-blue-800
                                    @elseif($project->status == 'cancelled') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($project->status) }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-500 mb-2">{{ $project->description ?? 'No description' }}</p>
                            <div class="flex justify-between items-center text-xs text-gray-500">
                                <span><i class="fas fa-calendar mr-1"></i>{{ $project->deadline ? $project->deadline->format('M d, Y') : 'No deadline' }}</span>
                                <span>${{ number_format($project->budget, 2) }}</span>
                            </div>
                            <div class="mt-3 flex space-x-2">
                                <a href="{{ route('projects.show', $project) }}" class="text-indigo-600 hover:text-indigo-900 text-sm">View</a>
                                <a href="{{ route('projects.edit', $project) }}" class="text-gray-600 hover:text-gray-900 text-sm">Edit</a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-500 text-center py-4">No projects yet. Create your first project for this client!</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

