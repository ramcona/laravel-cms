@extends('admin.layouts.app')

@section('title', 'Create New Employee')

@section('content')
    <div class="p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Create New Employee</h3>
            </div>
            <div class="p-4">
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <ul class="mb-0 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.employees.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Name</label>
                        <input type="text" class="form-input" id="name" name="name" value="{{ old('name') }}" required>
                    </div>
                    <div class="mb-4">
                        <label for="employee_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Employee ID</label>
                        <input type="text" class="form-input" id="employee_id" name="employee_id" value="{{ old('employee_id') }}" required>
                    </div>
                    <div class="mb-4">
                        <label for="phone_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Phone Number</label>
                        <input type="text" class="form-input" id="phone_number" name="phone_number" value="{{ old('phone_number') }}">
                    </div>
                    <div class="mb-4">
                        <label for="bidang_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Select Bidang</label>
                        <select name="bidang_id" id="bidang_id" class="form-select">
                            <option value="">-- Select Bidang --</option>
                            @foreach ($bidangs as $bidang)
                                <option value="{{ $bidang->id }}" {{ old('bidang_id') == $bidang->id ? 'selected' : '' }}>{{ $bidang->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="ultg_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Select ULTG</label>
                        <select name="ultg_id" id="ultg_id" class="form-select" required>
                            <option value="">-- Select ULTG --</option>
                            @foreach ($ultgs as $ultg)
                                <option value="{{ $ultg->id }}" {{ old('ultg_id') == $ultg->id ? 'selected' : '' }}>{{ $ultg->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Type</label>
                        <select name="type" id="type" class="form-select" required>
                            @foreach ($types as $type)
                                <option value="{{ $type }}" {{ old('type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4 relative">
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                        <input type="password" class="form-input" id="password" name="password" required>
                        <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5 text-gray-400 mt-6" onclick="togglePasswordVisibility('password')">
                            <i data-feather="eye" class="h-5 w-5"></i>
                        </button>
                    </div>
                    <div class="mb-4 relative">
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Confirm Password</label>
                        <input type="password" class="form-input" id="password_confirmation" name="password_confirmation" required>
                        <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5 text-gray-400 mt-6" onclick="togglePasswordVisibility('password_confirmation')">
                            <i data-feather="eye" class="h-5 w-5"></i>
                        </button>
                    </div>
                    <div class="mb-4">
                        <label for="image_profile" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Profile Image</label>
                        <input type="file" class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-400
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-md file:border-0
                            file:text-sm file:font-semibold
                            file:bg-blue-50 file:text-blue-700
                            hover:file:bg-blue-100" id="image_profile" name="image_profile">
                    </div>
                    <div class="flex space-x-2">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Create Employee</button>
                        <a href="{{ route('admin.employees.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection