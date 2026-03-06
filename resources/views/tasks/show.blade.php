@extends('layouts.app')

@section('title', $task->title)

@section('content')
<div class="py-6">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">{{ $task->title }}</h1>
            <div class="flex space-x-2">
                <a href="{{ route('tasks.edit', $task) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <a href="{{ route('tasks.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium py-2 px-4 rounded-lg">
                    Back
                </a>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">Task Details</h3>
                    <span class="px-3 py-1 text-sm font-medium rounded-full 
                        @if($task->status == 'done') bg-green-100 text-green-800
                        @elseif($task->status == 'doing') bg-blue-100 text-blue-800
                        @else bg-gray-100 text-gray-800 @endif">
                        {{ ucfirst($task->status) }}
                    </span>
                </div>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Project</p>
                        <p class="mt-1 text-sm text-gray-900">
                            <a href="{{ route('projects.show', $task->project) }}" class="text-indigo-600 hover:text-indigo-900">
                                {{ $task->project->name }}
                            </a>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Priority</p>
                        <p class="mt-1">
                            <span class="px-2 py-1 text-xs font-medium rounded-full 
                                @if($task->priority == 'high') bg-red-100 text-red-800
                                @elseif($task->priority == 'medium') bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst($task->priority) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Deadline</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $task->deadline ? $task->deadline->format('M d, Y') : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Created</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $task->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
                @if($task->description)
                <div class="mt-6">
                    <p class="text-sm font-medium text-gray-500">Description</p>
                    <p class="mt-1 text-sm text-gray-900">{{ $task->description }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

