@extends('layouts.app')

@section('title', $project->name)

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">{{ $project->name }}</h1>
            <div class="flex space-x-2">
                <a href="{{ route('projects.edit', $project) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <a href="{{ route('projects.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium py-2 px-4 rounded-lg">
                    Back
                </a>
            </div>
        </div>

        <!-- Project Info -->
        <div class="bg-white shadow rounded-lg mb-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">Project Information</h3>
                    <span class="px-3 py-1 text-sm font-medium rounded-full 
                        @if($project->status == 'completed') bg-green-100 text-green-800
                        @elseif($project->status == 'progress') bg-blue-100 text-blue-800
                        @elseif($project->status == 'cancelled') bg-red-100 text-red-800
                        @else bg-gray-100 text-gray-800 @endif">
                        {{ ucfirst($project->status) }}
                    </span>
                </div>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Client</p>
                        <p class="mt-1 text-sm text-gray-900">
                            <a href="{{ route('clients.show', $project->client) }}" class="text-indigo-600 hover:text-indigo-900">
                                {{ $project->client->name }}
                            </a>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Start Date</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $project->start_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Deadline</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $project->deadline ? $project->deadline->format('M d, Y') : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Budget</p>
                        <p class="mt-1 text-sm text-gray-900">${{ number_format($project->budget, 2) }}</p>
                    </div>
                </div>
                @if($project->description)
                <div class="mt-6">
                    <p class="text-sm font-medium text-gray-500">Description</p>
                    <p class="mt-1 text-sm text-gray-900">{{ $project->description }}</p>
                </div>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Tasks -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">Tasks</h3>
                    <a href="{{ route('tasks.create') }}?project_id={{ $project->id }}" class="text-indigo-600 hover:text-indigo-900">
                        <i class="fas fa-plus mr-1"></i>Add Task
                    </a>
                </div>
                <div class="p-6">
                    @if($project->tasks->count() > 0)
                        <ul class="divide-y divide-gray-200">
                            @foreach($project->tasks as $task)
                            <li class="py-3">
                                <div class="flex justify-between items-center">
                                    <div class="flex items-center">
                                        <input type="checkbox" {{ $task->status == 'done' ? 'checked' : '' }} 
                                            class="h-4 w-4 text-indigo-600 border-gray-300 rounded mr-3" disabled>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900 {{ $task->status == 'done' ? 'line-through text-gray-500' : '' }}">{{ $task->title }}</p>
                                            <p class="text-xs text-gray-500">{{ $task->project->name }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="px-2 py-1 text-xs font-medium rounded-full 
                                            @if($task->priority == 'high') bg-red-100 text-red-800
                                            @elseif($task->priority == 'medium') bg-yellow-100 text-yellow-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($task->priority) }}
                                        </span>
                                        <a href="{{ route('tasks.show', $task) }}" class="text-indigo-600 hover:text-indigo-900 text-sm">View</a>
                                    </div>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm text-gray-500 text-center py-4">No tasks yet.</p>
                    @endif
                </div>
            </div>

            <!-- Invoice -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">Invoice</h3>
                    @if(!$project->invoice)
                        <a href="{{ route('invoices.create') }}?project_id={{ $project->id }}" class="text-indigo-600 hover:text-indigo-900">
                            <i class="fas fa-plus mr-1"></i>Create Invoice
                        </a>
                    @endif
                </div>
                <div class="p-6">
                    @if($project->invoice)
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $project->invoice->invoice_number }}</p>
                                <p class="text-2xl font-bold text-gray-900">${{ number_format($project->invoice->amount, 2) }}</p>
                                <p class="text-sm text-gray-500">Due: {{ $project->invoice->due_date->format('M d, Y') }}</p>
                            </div>
                            <div class="text-right">
                                <span class="px-3 py-1 text-sm font-medium rounded-full 
                                    @if($project->invoice->status == 'paid') bg-green-100 text-green-800
                                    @elseif($project->invoice->status == 'overdue') bg-red-100 text-red-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ ucfirst($project->invoice->status) }}
                                </span>
                                <div class="mt-2">
                                    <a href="{{ route('invoices.show', $project->invoice) }}" class="text-indigo-600 hover:text-indigo-900 text-sm">View</a>
                                </div>
                            </div>
                        </div>
                    @else
                        <p class="text-sm text-gray-500 text-center py-4">No invoice yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

