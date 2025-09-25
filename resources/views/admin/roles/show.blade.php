@extends('admin.layouts.app')

@section('title', 'Role Details')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h3>Role Details: {{ $role->name }}</h3>
                    </div>
                    <div class="card-body">
                        <p><strong>Role Name:</strong> {{ $role->name }}</p>
                        <p><strong>Guard Name:</strong> {{ $role->guard_name }}</p>
                        <p><strong>Created At:</strong> {{ $role->created_at->format('M d, Y H:i A') }}</p>
                        <p><strong>Last Updated:</strong> {{ $role->updated_at->format('M d, Y H:i A') }}</p>

                        <h4 class="mt-4">Assigned Permissions:</h4>
                        @if ($role->permissions->count() > 0)
                            <ul>
                                @foreach ($role->permissions as $permission)
                                    <li>{{ $permission->name }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p>No permissions assigned to this role.</p>
                        @endif

                        <h4 class="mt-4">Users with this Role:</h4>
                        @if ($role->users->count() > 0)
                            <ul>
                                @foreach ($role->users as $user)
                                    <li>{{ $user->name }} ({{ $user->email }})</li>
                                @endforeach
                            </ul>
                        @else
                            <p>No users assigned to this role.</p>
                        @endif

                        <div class="mt-4">
                            <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-warning">Edit Role</a>
                            <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Back to Roles</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection