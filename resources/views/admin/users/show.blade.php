@extends('admin.layouts.app')

@section('title', 'User Details')

@section('content')
    <div class="p-4">
        <div class="card rounded-lg shadow-lg">
            <div class="p-4 border-b border-gray-700">
                <h3 class="text-xl font-semibold text-gray-100">User Details</h3>
            </div>
            <div class="p-4 text-gray-100">
                <p class="mb-2"><strong>Name:</strong> {{ $user->name }}</p>
                <p class="mb-2"><strong>Email:</strong> {{ $user->email }}</p>
                <p class="mb-2"><strong>Roles:</strong> {{ $user->getRoleNames()->implode(', ') }}</p>
                <p class="mb-2"><strong>Status:</strong>
                    @if ($user->deleted_at)
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Inactive</span>
                    @else
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                    @endif
                </p>
                <p class="mb-2"><strong>Created At:</strong> {{ $user->created_at->format('M d, Y H:i A') }}</p>
                <p class="mb-4"><strong>Last Updated:</strong> {{ $user->updated_at->format('M d, Y H:i A') }}</p>

                <div class="flex space-x-2">
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">Edit User</a>
                    <a href="{{ route('admin.users.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Back to Users</a>
                </div>
            </div>
        </div>
    </div>
@endsection

