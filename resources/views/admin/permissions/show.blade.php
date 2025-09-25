@extends('admin.layouts.app')

@section('title', 'Permission Details')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h3>Permission Details: {{ $permission->name }}</h3>
                    </div>
                    <div class="card-body">
                        <p><strong>Permission Name:</strong> {{ $permission->name }}</p>
                        <p><strong>Guard Name:</strong> {{ $permission->guard_name }}</p>
                        <p><strong>Created At:</strong> {{ $permission->created_at->format('M d, Y H:i A') }}</p>
                        <p><strong>Last Updated:</strong> {{ $permission->updated_at->format('M d, Y H:i A') }}</p>

                        <h4 class="mt-4">Assigned Roles:</h4>
                        @if ($permission->roles->count() > 0)
                            <ul>
                                @foreach ($permission->roles as $role)
                                    <li>{{ $role->name }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p>No roles assigned to this permission.</p>
                        @endif

                        <div class="mt-4">
                            <a href="{{ route('admin.permissions.edit', $permission->id) }}" class="btn btn-warning">Edit Permission</a>
                            <a href="{{ route('admin.permissions.index') }}" class="btn btn-secondary">Back to Permissions</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection