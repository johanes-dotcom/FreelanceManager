@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Dashboard</h1>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Clients -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-md bg-blue-500 p-3">
                                <i class="fas fa-users text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Clients</dt>
                                <dd class="text-3xl font-semibold text-gray-900">{{ $totalClients }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Projects -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-md bg-purple-500 p-3">
                                <i class="fas fa-folder text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Projects</dt>
                                <dd class="text-3xl font-semibold text-gray-900">{{ $totalProjects }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Invoices -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-md bg-yellow-500 p-3">
                                <i class="fas fa-file-invoice-dollar text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Invoices</dt>
                                <dd class="text-3xl font-semibold text-gray-900">{{ $totalInvoices }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Revenue -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-md bg-green-500 p-3">
                                <i class="fas fa-dollar-sign text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Revenue</dt>
                                <dd class="text-3xl font-semibold text-gray-900">${{ number_format($totalRevenue, 2) }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Task Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-md bg-green-500 p-3">
                                <i class="fas fa-check-circle text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Tasks Completed</dt>
                                <dd class="text-3xl font-semibold text-gray-900">{{ $tasksCompleted }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-md bg-orange-500 p-3">
                                <i class="fas fa-clock text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Tasks Pending</dt>
                                <dd class="text-3xl font-semibold text-gray-900">{{ $tasksPending }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Projects & Clients -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Recent Projects -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-5 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Recent Projects</h3>
                </div>
                <div class="p-5">
                    @if($recentProjects->count() > 0)
                        <ul class="divide-y divide-gray-200">
                            @foreach($recentProjects as $project)
                            <li class="py-3">
                                <a href="{{ route('projects.show', $project) }}" class="flex justify-between items-center hover:bg-gray-50 -mx-2 px-2 py-1 rounded">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $project->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $project->client->name }}</p>
                                    </div>
                                    <span class="px-2 py-1 text-xs font-medium rounded-full 
                                        @if($project->status == 'completed') bg-green-100 text-green-800
                                        @elseif($project->status == 'progress') bg-blue-100 text-blue-800
                                        @elseif($project->status == 'cancelled') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($project->status) }}
                                    </span>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm text-gray-500 text-center py-4">No projects yet</p>
                    @endif
                </div>
            </div>

            <!-- Recent Clients -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-5 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Recent Clients</h3>
                </div>
                <div class="p-5">
                    @if($recentClients->count() > 0)
                        <ul class="divide-y divide-gray-200">
                            @foreach($recentClients as $client)
                            <li class="py-3">
                                <a href="{{ route('clients.show', $client) }}" class="flex justify-between items-center hover:bg-gray-50 -mx-2 px-2 py-1 rounded">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $client->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $client->email }}</p>
                                    </div>
                                    <span class="text-sm text-gray-400">{{ $client->projects_count }} projects</span>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm text-gray-500 text-center py-4">No clients yet</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Overdue Items -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Overdue Tasks -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-5 py-4 border-b border-gray-200 bg-red-50">
                    <h3 class="text-lg font-medium text-red-800">Overdue Tasks</h3>
                </div>
                <div class="p-5">
                    @if($overdueTasks->count() > 0)
                        <ul class="divide-y divide-gray-200">
                            @foreach($overdueTasks as $task)
                            <li class="py-3">
                                <a href="{{ route('tasks.show', $task) }}" class="flex justify-between items-center hover:bg-gray-50 -mx-2 px-2 py-1 rounded">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $task->title }}</p>
                                        <p class="text-sm text-gray-500">{{ $task->project->name }}</p>
                                    </div>
                                    <span class="text-sm text-red-500">{{ $task->deadline->format('M d, Y') }}</span>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm text-gray-500 text-center py-4">No overdue tasks</p>
                    @endif
                </div>
            </div>

            <!-- Overdue Invoices -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-5 py-4 border-b border-gray-200 bg-red-50">
                    <h3 class="text-lg font-medium text-red-800">Overdue Invoices</h3>
                </div>
                <div class="p-5">
                    @if($overdueInvoices->count() > 0)
                        <ul class="divide-y divide-gray-200">
                            @foreach($overdueInvoices as $invoice)
                            <li class="py-3">
                                <a href="{{ route('invoices.show', $invoice) }}" class="flex justify-between items-center hover:bg-gray-50 -mx-2 px-2 py-1 rounded">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $invoice->invoice_number }}</p>
                                        <p class="text-sm text-gray-500">{{ $invoice->project->name }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-900">${{ number_format($invoice->amount, 2) }}</p>
                                        <p class="text-sm text-red-500">{{ $invoice->due_date->format('M d, Y') }}</p>
                                    </div>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm text-gray-500 text-center py-4">No overdue invoices</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

