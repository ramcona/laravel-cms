@extends('admin.layouts.app')

@section('title', 'Assign Permissions to Role')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h3>Assign Permissions to Role: {{ $role->name }}</h3>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.roles.assign-permissions', $role->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="permissions" class="form-label">Permissions</label>
                                <div class="row">
                                    @foreach ($permissions->groupBy(function($permission) { return explode('-', $permission->name)[0]; }) as $group => $groupedPermissions)
                                        <div class="col-md-4">
                                            <h5>{{ ucfirst($group) }}</h5>
                                            @foreach ($groupedPermissions as $permission)
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="permission-{{ $permission->id }}" {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="permission-{{ $permission->id }}">
                                                        {{ $permission->name }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Assign Permissions</button>
                            <a href="{{ route('admin.roles.show', $role->id) }}" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection