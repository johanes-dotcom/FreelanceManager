@extends('layouts.app')

@section('title', $invoice->invoice_number)

@section('content')
<div class="py-6">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Invoice {{ $invoice->invoice_number }}</h1>
            <div class="flex space-x-2">
                <a href="{{ route('invoices.edit', $invoice) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <a href="{{ route('invoices.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium py-2 px-4 rounded-lg">
                    Back
                </a>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">Invoice Details</h3>
                    <span class="px-3 py-1 text-sm font-medium rounded-full 
                        @if($invoice->status == 'paid') bg-green-100 text-green-800
                        @elseif($invoice->status == 'overdue') bg-red-100 text-red-800
                        @else bg-yellow-100 text-yellow-800 @endif">
                        {{ ucfirst($invoice->status) }}
                    </span>
                </div>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Invoice Number</p>
                        <p class="mt-1 text-lg font-bold text-gray-900">{{ $invoice->invoice_number }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Amount</p>
                        <p class="mt-1 text-2xl font-bold text-gray-900">${{ number_format($invoice->amount, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Project</p>
                        <p class="mt-1 text-sm text-gray-900">
                            <a href="{{ route('projects.show', $invoice->project) }}" class="text-indigo-600 hover:text-indigo-900">
                                {{ $invoice->project->name }}
                            </a>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Due Date</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $invoice->due_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Created</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $invoice->created_at->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Client</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $invoice->project->client->name }}</p>
                    </div>
                </div>

                @if($invoice->status !== 'paid')
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <form action="{{ route('invoices.markAsPaid', $invoice) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg">
                            <i class="fas fa-check mr-2"></i>Mark as Paid
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

