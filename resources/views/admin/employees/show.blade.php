@extends('admin.layouts.app')

@section('title', 'Employee Details')

@section('content')
    <div class="p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Employee Details: {{ $employee->name }}</h3>
            </div>
            <div class="p-4">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Name:</label>
                    <p class="mt-1 text-lg text-gray-900 dark:text-gray-100">{{ $employee->name }}</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Employee ID:</label>
                    <p class="mt-1 text-lg text-gray-900 dark:text-gray-100">{{ $employee->employee_id }}</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Phone Number:</label>
                    <p class="mt-1 text-lg text-gray-900 dark:text-gray-100">{{ $employee->phone_number ?? 'N/A' }}</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Bidang:</label>
                    <p class="mt-1 text-lg text-gray-900 dark:text-gray-100">{{ $employee->bidang->name ?? 'N/A' }}</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">ULTG:</label>
                    <p class="mt-1 text-lg text-gray-900 dark:text-gray-100">{{ $employee->ultg->name ?? 'N/A' }}</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Type:</label>
                    <p class="mt-1 text-lg text-gray-900 dark:text-gray-100">{{ $employee->type }}</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Profile Image:</label>
                    @if ($employee->image_profile)
                        <img src="{{ asset('storage/' . $employee->image_profile) }}" alt="Profile Image" class="mt-2 w-32 h-32 object-cover rounded">
                    @else
                        <p class="mt-1 text-lg text-gray-900 dark:text-gray-100">N/A</p>
                    @endif
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.employees.edit', $employee->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Edit</a>
                    <a href="{{ route('admin.employees.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Back to List</a>
                </div>
            </div>
        </div>
    </div>
@endsection