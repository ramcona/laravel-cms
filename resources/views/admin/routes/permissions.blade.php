@extends('admin.layouts.app')

@section('title', 'Assign Route Permissions')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h3>Assign Permissions to Route: {{ $routeManagement->route_name }}</h3>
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

                        <form action="{{ route('admin.routes.assign-permissions', $routeManagement->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="permissions" class="form-label">Permissions</label>
                                <select name="permissions[]" id="permissions" class="form-select" multiple>
                                    @foreach ($permissions as $permission)
                                        <option value="{{ $permission->name }}" {{ in_array($permission->name, old('permissions', $routePermissions)) ? 'selected' : '' }}>{{ $permission->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Assign Permissions</button>
                            <a href="{{ route('admin.routes.show', $routeManagement->id) }}" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection