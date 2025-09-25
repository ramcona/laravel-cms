@extends('admin.layouts.app')

@section('title', 'Edit Role')

@section('content')
    <div class="p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Edit Role: {{ $role->name }}</h3>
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

                <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Role Name</label>
                        <input type="text" class="form-input" id="name" name="name" value="{{ old('name', $role->name) }}" required>
                    </div>
                    <div class="mb-4">
                        <label for="permissions" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Assign Permissions</label>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-2">
                            @foreach ($permissions->groupBy(function($permission) { return explode('-', $permission->name)[0]; }) as $group => $groupedPermissions)
                                <div>
                                    <h5 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">{{ ucfirst($group) }}</h5>
                                    @foreach ($groupedPermissions as $permission)
                                        <div class="flex items-center mb-2">
                                            <input class="form-checkbox h-4 w-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500" type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="permission-{{ $permission->id }}" {{ in_array($permission->name, old('permissions', $rolePermissions)) ? 'checked' : '' }}>
                                            <label class="ml-2 block text-sm text-gray-900 dark:text-gray-100" for="permission-{{ $permission->id }}">
                                                {{ $permission->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update Role</button>
                        <a href="{{ route('admin.roles.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection