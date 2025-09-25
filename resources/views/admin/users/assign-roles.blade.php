@extends('admin.layouts.app')

@section('title', 'Assign Roles to User')

@section('content')
    @extends('admin.layouts.app')

@section('title', 'Assign Roles to User')

@section('content')
    <div class="max-w-3xl mx-auto p-4">
        <div class="card rounded-lg shadow-lg">
            <div class="p-4 border-b border-gray-700">
                <h3 class="text-xl font-semibold text-gray-100">Assign Roles to {{ $user->name }}</h3>
            </div>
            <div class="p-4">
                <form action="{{ route('admin.users.assign-roles', $user->id) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="roles" class="block text-sm font-medium text-gray-300">Roles</label>
                        <select name="roles[]" id="roles" class="form-select mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-gray-700 text-gray-100 focus:ring-blue-500 focus:border-blue-500" multiple>
                            @foreach ($roles as $role)
                                <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex justify-end space-x-2">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Assign Roles</button>
                        <a href="{{ route('admin.users.show', $user->id) }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection